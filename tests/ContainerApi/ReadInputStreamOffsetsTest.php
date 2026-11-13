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

final class ReadInputStreamOffsetsTest extends TestCase
{
    public function testReadInputStreamOffsetsWithSuccessfulResponseReturnsOffsets(): void
    {
        $handler = new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                '{"data":{"type":"consumer-offsets","attributes":{"offsets":[{"partition":0,"offset":5}]}}}',
            ),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $offsets = $containerApi->readInputStreamOffsets();

        $request = $handler->getLastRequest();
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/stream-api/input-stream/offsets', $request->getUri()->getPath());
        self::assertSame(
            '{"data":{"type":"consumer-offsets","attributes":{"offsets":[{"partition":0,"offset":5}]}}}',
            $offsets,
        );
    }

    #[TestWith([400], 'client error')]
    #[TestWith([503], 'server error')]
    public function testReadInputStreamOffsetsWithFailedResponseThrowsApiFailure(int $status): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode($status);

        $handler = new MockHandler([
            new Response($status, ['Content-Type' => 'application/json'], '{"message":"Request failed."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->readInputStreamOffsets();
    }
}
