<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class LogFailed extends \Exception implements ContainerApiException
{
    public static function withPrevious(\Exception $e): self
    {
        return new self('Unable to log message', $e->getCode(), $e);
    }
}
