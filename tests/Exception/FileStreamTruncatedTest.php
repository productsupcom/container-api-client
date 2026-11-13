<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\Exception;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\Exception\FileStreamTruncated;

final class FileStreamTruncatedTest extends TestCase
{
    public function testAfterTransferFailureWithTransportFailureHoldsItAsPrevious(): void
    {
        $transportFailure = new ConnectException('Connection refused.', new Request('GET', '/input/input/stream'));

        $exception = FileStreamTruncated::afterTransferFailure($transportFailure);

        self::assertSame($transportFailure, $exception->getPrevious());
        self::assertSame('The file stream transfer failed.', $exception->getMessage());
    }
}
