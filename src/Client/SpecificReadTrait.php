<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

trait SpecificReadTrait
{
    public function yieldFromInputFile(array $queryParameters = []): \Traversable
    {
        yield from $this->yieldFromFile(ContainerApiInterface::FILE_INPUT, $queryParameters);
    }

    public function yieldBatchFromInputFile(int $batchSize, array $queryParameters = []): \Traversable
    {
        yield from $this->yieldBatchFromFile(ContainerApiInterface::FILE_INPUT, $this->queryParamsForNextBatch($batchSize, $queryParameters));
    }

    /**
     * @deprecated Use ContainerApiStream::streamFromFile(), which reads every item in one request.
     */
    public function streamFromInput(array $queryParameters = []): \Generator
    {
        yield from $this->streamFrom(ContainerApiInterface::FILE_INPUT, $queryParameters);
    }

    public function yieldFromNewFile(array $queryParameters = []): \Traversable
    {
        yield from $this->yieldFromFile(ContainerApiInterface::FILE_NEW, $queryParameters);
    }

    public function yieldBatchFromNewFile(int $batchSize, array $queryParameters = []): \Traversable
    {
        yield from $this->yieldBatchFromFile(ContainerApiInterface::FILE_NEW, $this->queryParamsForNextBatch($batchSize, $queryParameters));
    }

    public function yieldFromModifiedFile(array $queryParameters = []): \Traversable
    {
        yield from $this->yieldFromFile(ContainerApiInterface::FILE_MODIFIED, $queryParameters);
    }

    public function yieldBatchFromModifiedFile(int $batchSize, array $queryParameters = []): \Traversable
    {
        yield from $this->yieldBatchFromFile(ContainerApiInterface::FILE_MODIFIED, $this->queryParamsForNextBatch($batchSize, $queryParameters));
    }

    public function yieldFromUnchangedFile(array $queryParameters = []): \Traversable
    {
        yield from $this->yieldFromFile(ContainerApiInterface::FILE_UNCHANGED, $queryParameters);
    }

    public function yieldBatchFromUnchangedFile(int $batchSize, array $queryParameters = []): \Traversable
    {
        yield from $this->yieldBatchFromFile(ContainerApiInterface::FILE_UNCHANGED, $this->queryParamsForNextBatch($batchSize, $queryParameters));
    }

    public function yieldFromDeletedFile(array $queryParameters = []): \Traversable
    {
        yield from $this->yieldFromFile(ContainerApiInterface::FILE_DELETED, $queryParameters);
    }

    public function yieldBatchFromDeletedFile(int $batchSize, array $queryParameters = []): \Traversable
    {
        yield from $this->yieldBatchFromFile(ContainerApiInterface::FILE_DELETED, $this->queryParamsForNextBatch($batchSize, $queryParameters));
    }

    abstract public function yieldFromFile(string $file, array $queryParameters = []): \Traversable;

    abstract public function yieldBatchFromFile(string $file, array $queryParameters = []): \Traversable;

    private function queryParamsForNextBatch(int $batchSize, array $queryParameters = []): array
    {
        return array_merge(['size' => $batchSize], $queryParameters);
    }
}
