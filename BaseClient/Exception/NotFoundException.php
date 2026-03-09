<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class NotFoundException extends \RuntimeException implements ClientException
{
    public function __construct(string $message)
    {
        parent::__construct($message, 404);
    }
}
