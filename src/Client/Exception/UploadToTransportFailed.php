<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class UploadToTransportFailed extends \Exception implements ContainerApiException
{
    public static function withPrevious(\Exception $exception): self
    {
        return new self('Upload to transport failed.', $exception->getCode(), $exception);
    }
}
