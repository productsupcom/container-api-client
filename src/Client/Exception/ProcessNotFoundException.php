<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class ProcessNotFoundException extends \Exception implements ContainerApiException
{
    private ?string $uuid = null;

    public static function withUuid(string $uuid): self
    {
        $self = new self("Process not found for uuid: {$uuid}.");
        $self->uuid = $uuid;

        return $self;
    }

    public function getUuid(): ?string
    {
        return $this->uuid;
    }
}
