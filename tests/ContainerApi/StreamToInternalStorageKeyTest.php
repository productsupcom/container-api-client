<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;

final class StreamToInternalStorageKeyTest extends TestCase
{
    public function testStreamToInternalStorageKeyWithInvalidBucketThrowsApiFailure(): void
    {
        self::expectException(ApiFailureException::class);

        $handler = new MockHandler([
            new Response(400, ['Content-Type' => 'application/json'], '{"message": "Bucket id is not a valid UUID. Check the bucket linked to your connector and run again.", "errors": []}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->streamToInternalStorageKey(Utils::streamFor('content'), 'key');
    }

    public function testStreamDataToInternalStorageKeyWithInvalidBucketThrowsApiFailure(): void
    {
        self::expectException(ApiFailureException::class);

        $handler = new MockHandler([
            new Response(400, ['Content-Type' => 'application/json'], '{"message": "Bucket id is not a valid UUID. Check the bucket linked to your connector and run again.", "errors": []}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->streamDataToInternalStorageKey('content', 'key');
    }
}
