<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

final class FileStreamTruncated extends ApiFailureException
{
    public static function beforeEndFrame(): self
    {
        return new self('The file stream ended before its end frame.');
    }

    public static function afterTransferFailure(\Throwable $previous): self
    {
        return new self('The file stream transfer failed.', previous: $previous);
    }
}
