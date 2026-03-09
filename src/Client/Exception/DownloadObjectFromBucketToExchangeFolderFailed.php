<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class DownloadObjectFromBucketToExchangeFolderFailed extends \Exception implements ContainerApiException
{
    public static function withPrevious(\Exception $exception): self
    {
        return new self('Download object from bucket to exchange folder failed.', $exception->getCode(), $exception);
    }
}
