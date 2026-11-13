<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

final class FileStreamFailed extends ApiFailureException
{
    private function __construct(private readonly string $serverMessage)
    {
        parent::__construct('The file stream failed on the container API.');
    }

    public static function withServerMessage(string $serverMessage): self
    {
        return new self($serverMessage);
    }

    public function serverMessage(): string
    {
        return $this->serverMessage;
    }
}
