<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class DeleteObjectFromBucketFailed extends \Exception implements ContainerApiException
{
    public static function withPrevious(\Exception $exception): self
    {
        return new self('Delete object form bucket failed.', $exception->getCode(), $exception);
    }
}
