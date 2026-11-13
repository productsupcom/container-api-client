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

final class ReadStreamContextTest extends TestCase
{
    public function testReadStreamContextWithSuccessfulResponseReturnsContext(): void
    {
        $handler = new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                '{"message":"","data":{"input_stream_id":"2","output_stream_id":"1"}}',
            ),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $context = $containerApi->readStreamContext();

        $request = $handler->getLastRequest();
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/stream-api/stream-context', $request->getUri()->getPath());
        self::assertSame(['input_stream_id' => '2', 'output_stream_id' => '1'], $context);
    }

    #[TestWith([400], 'client error')]
    #[TestWith([503], 'server error')]
    public function testReadStreamContextWithFailedResponseThrowsApiFailure(int $status): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode($status);

        $handler = new MockHandler([
            new Response($status, ['Content-Type' => 'application/json'], '{"message":"Request failed."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->readStreamContext();
    }
}
