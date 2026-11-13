<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

use Productsup\CDE\ContainerApi\Exception\FileNotFoundException;
use Productsup\CDE\ContainerApi\Exception\FileStreamCorrupted;
use Productsup\CDE\ContainerApi\Exception\FileStreamFailed;
use Productsup\CDE\ContainerApi\Exception\FileStreamRejected;
use Productsup\CDE\ContainerApi\Exception\FileStreamTruncated;

interface ContainerApiStream
{
    /**
     * @return \Generator<int, array<array-key, mixed>>
     *
     * @throws FileNotFoundException
     * @throws FileStreamRejected
     * @throws FileStreamTruncated
     * @throws FileStreamFailed
     * @throws FileStreamCorrupted
     */
    public function streamFromFile(string $file, array $queryParameters = []): \Generator;

    /**
     * @throws FileStreamRejected
     * @throws FileStreamTruncated
     */
    public function streamToFile(string $file, \Generator $items): void;
}
