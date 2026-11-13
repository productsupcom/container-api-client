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

final class ListOnTransportTest extends TestCase
{
    public function testListOnTransportWithSuccessfulResponseReturnsFiles(): void
    {
        $handler = new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                '{"message":"File list.","data":[{"key":"feed.csv","path":"https://transport.example/feed.csv"}]}',
            ),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $files = $containerApi->listOnTransport(['site_channel_id' => '123']);

        $request = $handler->getLastRequest();
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/list/on-transport', $request->getUri()->getPath());
        self::assertSame('site_channel_id=123', $request->getUri()->getQuery());
        self::assertSame([['key' => 'feed.csv', 'path' => 'https://transport.example/feed.csv']], $files);
    }

    #[TestWith([400], 'client error')]
    #[TestWith([503], 'server error')]
    public function testListOnTransportWithFailedResponseThrowsApiFailure(int $status): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode($status);

        $handler = new MockHandler([
            new Response($status, ['Content-Type' => 'application/json'], '{"message":"Request failed."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->listOnTransport();
    }
}
