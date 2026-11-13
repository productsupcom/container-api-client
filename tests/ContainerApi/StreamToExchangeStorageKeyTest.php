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

final class StreamToExchangeStorageKeyTest extends TestCase
{
    public function testStreamToExchangeStorageKeyWithSuccessfulResponseSendsStream(): void
    {
        $handler = new MockHandler([
            new Response(202, ['Content-Type' => 'application/json'], '{"message":"Data streamed successfully."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->streamToExchangeStorageKey(Utils::streamFor("id,name\n1,one\n"), 'feed.csv');

        $request = $handler->getLastRequest();
        self::assertSame('PUT', $request->getMethod());
        self::assertSame('/run-storage/unspecified/feed.csv', $request->getUri()->getPath());
        self::assertSame("id,name\n1,one\n", (string) $request->getBody());
    }

    public function testStreamToExchangeStorageKeyWithConflictThrowsApiFailure(): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode(409);

        $handler = new MockHandler([
            new Response(409, ['Content-Type' => 'application/json'], '{"message":"File size reached maximum."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->streamToExchangeStorageKey(Utils::streamFor("id,name\n1,one\n"), 'feed.csv');
    }
}
