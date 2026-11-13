<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

trait SpecificWriteTrait
{
    public function appendToOutputFile(array $item): void
    {
        $this->appendToFile(ContainerApiInterface::FILE_OUTPUT, $item);
    }

    public function appendManyToOutputFile(array $items): void
    {
        $this->appendManyToFile(ContainerApiInterface::FILE_OUTPUT, $items);
    }

    public function appendToFeedbackFile(array $item): void
    {
        $this->appendToFile(ContainerApiInterface::FILE_FEEDBACK, $item);
    }

    public function appendManyToFeedbackFile(array $items): void
    {
        $this->appendManyToFile(ContainerApiInterface::FILE_FEEDBACK, $items);
    }

    /**
     * @deprecated Use ContainerApiStream::streamToFile(), which writes every item in one request.
     */
    public function streamToOutput(\Generator $itemsGenerator): void
    {
        $this->streamTo(ContainerApiInterface::FILE_OUTPUT, $itemsGenerator);
    }

    abstract public function appendToFile(string $file, array $item, ?string $separator = null): void;

    abstract public function appendManyToFile(string $file, array $items, ?string $separator = null): void;

    /**
     * @deprecated Use ContainerApiStream::streamToFile(), which writes every item in one request.
     */
    abstract public function streamTo(string $file, \Generator $itemsGenerator): void;
}
