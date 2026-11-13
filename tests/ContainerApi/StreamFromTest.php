<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;

final class StreamFromTest extends TestCase
{
    public function testStreamFromSendsMessagePackAcceptWithoutStreamOrHeadersHeader(): void
    {
        $handler = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{}'),
            new Response(200, ['Content-Type' => 'application/x-msgpack']),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        iterator_to_array($containerApi->streamFrom('input'), false);

        $request = $handler->getLastRequest();
        self::assertSame('/stream/input/input', $request->getUri()->getPath());
        self::assertSame('application/x-msgpack', $request->getHeaderLine('Accept'));
        self::assertFalse($request->hasHeader('stream'));
        self::assertFalse($request->hasHeader('headers'));
    }

    public function testStreamFromWithMissingContentTypeThrowsApiFailureException(): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionMessage('API Failed');
        self::expectExceptionCode(200);

        $handler = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{}'),
            new Response(200),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        iterator_to_array($containerApi->streamFrom('input'), false);
    }
}
