<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class NotificationFailed extends \Exception implements ContainerApiException
{
    public static function withPrevious(\Exception $e): self
    {
        return new self('Unable to send notification message', $e->getCode(), $e);
    }
}
