<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Model;

class Process
{
    public function __construct(
        private string $id,
        private string $status,
        private ?int $exitCode = null,
        private ?float $remainingSeconds = null,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getExitCode(): ?int
    {
        return $this->exitCode;
    }

    public function getRemainingSeconds(): ?float
    {
        return $this->remainingSeconds;
    }
}
