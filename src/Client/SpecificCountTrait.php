<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

use Productsup\CDE\ContainerApi\Exception\ApiFailureException;

trait SpecificCountTrait
{
    /**
     * @throws ApiFailureException
     */
    public function countItemsFromInputFile(): int
    {
        return $this->countItemsFromFile(ContainerApiInterface::FILE_INPUT);
    }

    /**
     * @throws ApiFailureException
     */
    public function countItemsFromNewFile(): int
    {
        return $this->countItemsFromFile(ContainerApiInterface::FILE_NEW);
    }

    /**
     * @throws ApiFailureException
     */
    public function countItemsFromModifiedFile(): int
    {
        return $this->countItemsFromFile(ContainerApiInterface::FILE_MODIFIED);
    }

    /**
     * @throws ApiFailureException
     */
    public function countItemsFromUnchangedFile(): int
    {
        return $this->countItemsFromFile(ContainerApiInterface::FILE_UNCHANGED);
    }

    /**
     * @throws ApiFailureException
     */
    public function countItemsFromDeletedFile(): int
    {
        return $this->countItemsFromFile(ContainerApiInterface::FILE_DELETED);
    }

    abstract public function countItemsFromFile(string $file): int;
}
