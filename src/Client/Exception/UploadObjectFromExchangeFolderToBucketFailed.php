<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class UploadObjectFromExchangeFolderToBucketFailed extends \Exception implements ContainerApiException
{
    public static function withPrevious(\Exception $exception): self
    {
        return new self('Upload object from exchange folder to bucket failed.', $exception->getCode(), $exception);
    }
}
