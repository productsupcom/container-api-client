<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

trait SpecificLogTrait
{
    public function debug(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_DEBUG, $message, $context);
    }

    public function info(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_INFO, $message, $context);
    }

    public function notice(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_NOTICE, $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_WARNING, $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_ERROR, $message, $context);
    }

    public function critical(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_CRITICAL, $message, $context);
    }

    public function alert(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_ALERT, $message, $context);
    }

    public function emergency(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_EMERGENCY, $message, $context);
    }

    public function success(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_SUCCESS, $message, $context);
    }

    public function report(string $message, array $context = []): void
    {
        $this->log(ContainerApiInterface::LOG_LEVEL_REPORT, $message, $context);
    }


    abstract public function log(string $level, string $message, array $context = []): void;
}
