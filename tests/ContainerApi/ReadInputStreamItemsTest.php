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

final class ReadInputStreamItemsTest extends TestCase
{
    public function testReadInputStreamItemsSendsJsonAcceptWithoutStreamHeader(): void
    {
        $handler = new MockHandler([new Response(200)]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->readInputStreamItems();

        $request = $handler->getLastRequest();
        self::assertSame('application/json', $request->getHeaderLine('Accept'));
        self::assertFalse($request->hasHeader('stream'));
    }

    public function testReadInputStreamItemsWithSuccessfulResponseReturnsItems(): void
    {
        $handler = new MockHandler([
            new Response(200, ['Content-Type' => 'application/x-ndjson'], '{"item":{"offset":"0","id":"22522"}}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $items = $containerApi->readInputStreamItems();

        $request = $handler->getLastRequest();
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/stream-api/input-stream/items', $request->getUri()->getPath());
        self::assertSame('{"item":{"offset":"0","id":"22522"}}', (string) $items);
    }

    #[TestWith([400], 'client error')]
    #[TestWith([503], 'server error')]
    public function testReadInputStreamItemsWithFailedResponseThrowsApiFailure(int $status): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode($status);

        $handler = new MockHandler([
            new Response($status, ['Content-Type' => 'application/json'], '{"message":"Request failed."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->readInputStreamItems();
    }
}
