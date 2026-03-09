<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class ApiFailureException extends \Exception implements ContainerApiException
{
    public static function withPrevious(\Exception $e): self
    {
        return new self('API Failed', $e->getCode(), $e);
    }
}
