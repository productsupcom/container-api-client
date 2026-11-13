<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Stream;

use MessagePack\Exception\UnpackingFailedException;
use MessagePack\MessagePack;
use Productsup\CDE\ContainerApi\Exception\FileStreamCorrupted;
use Productsup\CDE\ContainerApi\Exception\FileStreamFailed;
use Productsup\CDE\ContainerApi\Exception\FileStreamTruncated;
use Psr\Http\Message\StreamInterface;

final class ItemStreamCodec
{
    private const KIND_ITEM = 0x01;
    private const KIND_END = 0x02;
    private const KIND_ERROR = 0x03;
    private const HEADER_BYTES = 5;
    private const END_PAYLOAD_BYTES = 8;
    private const MAX_BYTES_PER_READ = 32 * 1024;

    public static function packItem(array $item): string
    {
        return self::frame(self::KIND_ITEM, MessagePack::pack($item));
    }

    public static function packEnd(int $itemCount): string
    {
        return self::frame(self::KIND_END, \pack('J', $itemCount));
    }

    /**
     * @return \Generator<int, array<array-key, mixed>>
     *
     * @throws FileStreamTruncated
     * @throws FileStreamCorrupted
     * @throws FileStreamFailed
     */
    public static function items(StreamInterface $stream): \Generator
    {
        $yieldedItemCount = 0;
        $header = self::nextHeader($stream);
        while (self::isItemFrame($header)) {
            yield self::item(self::readExactly($stream, $header['length']));
            $yieldedItemCount++;
            $header = self::nextHeader($stream);
        }

        if (self::isErrorFrame($header)) {
            throw self::serverFailure(self::readExactly($stream, $header['length']));
        }

        self::guardEndFrame($stream, $yieldedItemCount);
    }

    private static function frame(int $kind, string $payload): string
    {
        return \pack('CN', $kind, \strlen($payload)) . $payload;
    }

    /**
     * @return array{kind: int, length: int}
     *
     * @throws FileStreamTruncated
     * @throws FileStreamCorrupted
     */
    private static function nextHeader(StreamInterface $stream): array
    {
        $header = \unpack('Ckind/Nlength', self::readExactly($stream, self::HEADER_BYTES));
        if (self::hasUnknownKind($header)) {
            throw FileStreamCorrupted::withUnknownKind();
        }

        if (self::isMalformedEndFrame($header)) {
            throw FileStreamCorrupted::withMalformedEndFrame();
        }

        return $header;
    }

    /**
     * @return array<array-key, mixed>
     *
     * @throws FileStreamCorrupted
     */
    private static function item(string $payload): array
    {
        $item = self::unpacked($payload);
        if (!\is_array($item)) {
            throw FileStreamCorrupted::withNonRowItem();
        }

        return $item;
    }

    /**
     * @throws FileStreamCorrupted
     */
    private static function serverFailure(string $payload): FileStreamFailed
    {
        $error = self::unpacked($payload);
        if (self::isMalformedError($error)) {
            throw FileStreamCorrupted::withMalformedErrorFrame();
        }

        return FileStreamFailed::withServerMessage($error['message']);
    }

    /**
     * @throws FileStreamTruncated
     * @throws FileStreamCorrupted
     */
    private static function guardEndFrame(StreamInterface $stream, int $yieldedItemCount): void
    {
        $endPayload = self::readExactly($stream, self::END_PAYLOAD_BYTES);
        if (self::hasBytesAfterEndFrame($stream)) {
            throw FileStreamCorrupted::withBytesAfterEndFrame();
        }

        if (self::hasItemCountMismatch($endPayload, $yieldedItemCount)) {
            throw FileStreamCorrupted::withItemCountMismatch();
        }
    }

    /**
     * @throws FileStreamCorrupted
     */
    private static function unpacked(string $payload): mixed
    {
        try {
            return MessagePack::unpack($payload);
        } catch (UnpackingFailedException $exception) {
            throw FileStreamCorrupted::withUndecodablePayload($exception);
        }
    }

    /**
     * @throws FileStreamTruncated
     */
    private static function readExactly(StreamInterface $stream, int $byteCount): string
    {
        $bytes = '';
        while (\strlen($bytes) < $byteCount) {
            $bytes .= self::readAtMost($stream, $byteCount - \strlen($bytes));
        }

        return $bytes;
    }

    /**
     * @throws FileStreamTruncated
     */
    private static function readAtMost(StreamInterface $stream, int $byteCount): string
    {
        if ($stream->eof()) {
            throw FileStreamTruncated::beforeEndFrame();
        }

        $bytes = $stream->read(\min($byteCount, self::MAX_BYTES_PER_READ));
        if ($bytes === '') {
            throw FileStreamTruncated::beforeEndFrame();
        }

        return $bytes;
    }

    private static function isItemFrame(array $header): bool
    {
        return $header['kind'] === self::KIND_ITEM;
    }

    private static function isErrorFrame(array $header): bool
    {
        return $header['kind'] === self::KIND_ERROR;
    }

    private static function hasUnknownKind(array $header): bool
    {
        return !\in_array($header['kind'], [self::KIND_ITEM, self::KIND_END, self::KIND_ERROR], true);
    }

    private static function isMalformedEndFrame(array $header): bool
    {
        return $header['kind'] === self::KIND_END && $header['length'] !== self::END_PAYLOAD_BYTES;
    }

    private static function isMalformedError(mixed $error): bool
    {
        return !\is_array($error) || !\is_string($error['message'] ?? null);
    }

    private static function hasBytesAfterEndFrame(StreamInterface $stream): bool
    {
        return !$stream->eof() && $stream->read(1) !== '';
    }

    private static function hasItemCountMismatch(string $endPayload, int $yieldedItemCount): bool
    {
        return \unpack('J', $endPayload)[1] !== $yieldedItemCount;
    }
}
