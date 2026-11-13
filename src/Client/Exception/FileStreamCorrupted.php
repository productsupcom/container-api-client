<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

use MessagePack\Exception\UnpackingFailedException;

final class FileStreamCorrupted extends ApiFailureException
{
    public static function withUnknownKind(): self
    {
        return new self('The file stream holds a frame of unknown kind.');
    }

    public static function withMalformedEndFrame(): self
    {
        return new self('The file stream holds an end frame without an 8-byte item count.');
    }

    public static function withBytesAfterEndFrame(): self
    {
        return new self('The file stream holds bytes after its end frame.');
    }

    public static function withItemCountMismatch(): self
    {
        return new self('The file stream holds a different number of items than its end frame declares.');
    }

    public static function withUndecodablePayload(UnpackingFailedException $previous): self
    {
        return new self('The file stream holds a frame payload that cannot be decoded.', previous: $previous);
    }

    public static function withNonRowItem(): self
    {
        return new self('The file stream holds an item that is not a row.');
    }

    public static function withMalformedErrorFrame(): self
    {
        return new self('The file stream holds an error frame without a message.');
    }
}
