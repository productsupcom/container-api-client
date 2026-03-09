<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Model;

class Classification
{
    public function __construct(
        private int $id,
        private string $path,
    ) {
    }

    public function id(): int
    {
        return $this->id;
    }

    public function path(): string
    {
        return $this->path;
    }
}
