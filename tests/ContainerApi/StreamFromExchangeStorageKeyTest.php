<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;

final class StreamFromExchangeStorageKeyTest extends TestCase
{
    public function testStreamFromExchangeStorageKeySendsOctetStreamAcceptWithoutStreamHeader(): void
    {
        $handler = new MockHandler([new Response(200)]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->streamFromExchangeStorageKey('feed.csv');

        $request = $handler->getLastRequest();
        self::assertSame('application/octet-stream', $request->getHeaderLine('Accept'));
        self::assertFalse($request->hasHeader('stream'));
    }

    public function testStreamFromExchangeStorageKeyWithSuccessfulResponseReturnsStoredContent(): void
    {
        $handler = new MockHandler([
            new Response(200, ['Content-Type' => 'application/octet-stream'], "id,name\n1,one\n"),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $content = $containerApi->streamFromExchangeStorageKey('feed.csv');

        $request = $handler->getLastRequest();
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/run-storage/unspecified/feed.csv', $request->getUri()->getPath());
        self::assertSame("id,name\n1,one\n", (string) $content);
    }

    #[TestWith([400], 'client error')]
    #[TestWith([503], 'server error')]
    public function testStreamFromExchangeStorageKeyWithFailedResponseThrowsApiFailure(int $status): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode($status);

        $handler = new MockHandler([
            new Response($status, ['Content-Type' => 'application/json'], '{"message":"Request failed."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->streamFromExchangeStorageKey('feed.csv');
    }
}
