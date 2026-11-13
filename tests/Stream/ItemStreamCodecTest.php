<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\Stream;

use GuzzleHttp\Psr7\BufferStream;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\Utils;
use MessagePack\MessagePack;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\Exception\FileStreamCorrupted;
use Productsup\CDE\ContainerApi\Exception\FileStreamFailed;
use Productsup\CDE\ContainerApi\Exception\FileStreamTruncated;
use Productsup\CDE\ContainerApi\Stream\ItemStreamCodec;

final class ItemStreamCodecTest extends TestCase
{
    public function testPackItemWithMapRowWritesItemFrame(): void
    {
        self::assertSame('01' . '00000005' . '81a2696401', \bin2hex(ItemStreamCodec::packItem(['id' => 1])));
    }

    public function testPackEndWithItemCountWritesEndFrame(): void
    {
        self::assertSame('02' . '00000008' . '0000000000000003', \bin2hex(ItemStreamCodec::packEnd(3)));
    }

    public function testItemsWithPackedRowsYieldsTheRows(): void
    {
        $stream = Utils::streamFor(
            ItemStreamCodec::packItem(['id' => 1, 'name' => 'Item 1'])
            . ItemStreamCodec::packItem(['a', 'b'])
            . ItemStreamCodec::packItem([])
            . ItemStreamCodec::packItem([2024 => 'x'])
            . ItemStreamCodec::packEnd(4),
        );

        self::assertSame(
            [['id' => 1, 'name' => 'Item 1'], ['a', 'b'], [], [2024 => 'x']],
            \iterator_to_array(ItemStreamCodec::items($stream)),
        );
    }

    public function testItemsWithEndFrameOnlyYieldsNoRows(): void
    {
        $stream = Utils::streamFor(ItemStreamCodec::packEnd(0));

        self::assertSame([], \iterator_to_array(ItemStreamCodec::items($stream)));
    }

    public function testItemsWithOneBytePerReadYieldsTheRows(): void
    {
        $packedStream = Utils::streamFor(ItemStreamCodec::packItem(['id' => 1]) . ItemStreamCodec::packEnd(1));
        $stream = FnStream::decorate($packedStream, [
            'read' => static fn (int $length): string => $packedStream->read(1),
        ]);

        self::assertSame([['id' => 1]], \iterator_to_array(ItemStreamCodec::items($stream)));
    }

    public function testItemsWithUnknownFrameKindThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds a frame of unknown kind.');

        $stream = Utils::streamFor(\hex2bin('04' . '00000000'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithFourByteEndFrameThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds an end frame without an 8-byte item count.');

        $stream = Utils::streamFor(\hex2bin('02' . '00000004' . '00000000'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithBytesAfterEndFrameThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds bytes after its end frame.');

        $stream = Utils::streamFor(
            ItemStreamCodec::packItem(['id' => 1]) . ItemStreamCodec::packEnd(1) . \hex2bin('00'),
        );

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithEndFrameDeclaringMoreItemsThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds a different number of items than its end frame declares.');

        $stream = Utils::streamFor(ItemStreamCodec::packItem(['id' => 1]) . ItemStreamCodec::packEnd(2));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithEndFrameDeclaringFewerItemsThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds a different number of items than its end frame declares.');

        $stream = Utils::streamFor(
            ItemStreamCodec::packItem(['id' => 1])
            . ItemStreamCodec::packItem(['id' => 2])
            . ItemStreamCodec::packEnd(1),
        );

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithUndecodableItemPayloadThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds a frame payload that cannot be decoded.');

        $stream = Utils::streamFor(\hex2bin('01' . '00000001' . 'c1'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithEmptyItemPayloadThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds a frame payload that cannot be decoded.');

        $stream = Utils::streamFor(\hex2bin('01' . '00000000'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithScalarItemThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds an item that is not a row.');

        $stream = Utils::streamFor(\hex2bin('01' . '0000000a') . MessagePack::pack('not a row'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithErrorFrameAfterRowsThrowsFileStreamFailed(): void
    {
        self::expectException(FileStreamFailed::class);
        self::expectExceptionMessage('The file stream failed on the container API.');

        $stream = Utils::streamFor(
            ItemStreamCodec::packItem(['id' => 1])
            . \hex2bin('03' . '0000001f') . MessagePack::pack(['message' => 'Reading items failed.']),
        );

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithUndecodableErrorPayloadThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds a frame payload that cannot be decoded.');

        $stream = Utils::streamFor(\hex2bin('03' . '00000001' . 'c1'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithErrorPayloadMissingMessageThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds an error frame without a message.');

        $stream = Utils::streamFor(
            \hex2bin('03' . '0000001e') . MessagePack::pack(['reason' => 'Reading items failed.']),
        );

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithNonStringErrorMessageThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds an error frame without a message.');

        $stream = Utils::streamFor(\hex2bin('03' . '0000000a') . MessagePack::pack(['message' => 1]));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithTimestampErrorPayloadThrowsFileStreamCorrupted(): void
    {
        self::expectException(FileStreamCorrupted::class);
        self::expectExceptionMessage('The file stream holds an error frame without a message.');

        $stream = Utils::streamFor(\hex2bin('03' . '00000006' . 'd6ff00000000'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithEmptyStreamThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream ended before its end frame.');

        $stream = Utils::streamFor('');

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithCutHeaderThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream ended before its end frame.');

        $stream = Utils::streamFor(\hex2bin('01' . '0000'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithCutPayloadThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream ended before its end frame.');

        $stream = Utils::streamFor(\hex2bin('01' . '00000005' . '81a269'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithStreamEndingAfterItemFramesThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream ended before its end frame.');

        $stream = new BufferStream();
        $stream->write(ItemStreamCodec::packItem(['id' => 1]));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithFrameLongerThanTheStreamThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream ended before its end frame.');

        $stream = Utils::streamFor(\hex2bin('01' . 'ffffffff' . '81a2696401'));

        \iterator_to_array(ItemStreamCodec::items($stream));
    }

    public function testItemsWithEmptyReadBeforeEofThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream ended before its end frame.');

        $stream = new FnStream([
            'read' => static fn (int $length): string => '',
            'eof' => static fn (): bool => false,
        ]);

        \iterator_to_array(ItemStreamCodec::items($stream));
    }
}
