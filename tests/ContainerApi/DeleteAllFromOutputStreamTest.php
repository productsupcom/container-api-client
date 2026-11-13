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

final class DeleteAllFromOutputStreamTest extends TestCase
{
    public function testDeleteAllFromOutputStreamWithSuccessfulResponseSendsDeleteAllRequest(): void
    {
        $handler = new MockHandler([new Response(204)]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->deleteAllFromOutputStream();

        $request = $handler->getLastRequest();
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame('/stream-api/output-stream/items', $request->getUri()->getPath());
        self::assertSame('all=true', $request->getUri()->getQuery());
    }

    #[TestWith([400], 'client error')]
    #[TestWith([503], 'server error')]
    public function testDeleteAllFromOutputStreamWithFailedResponseThrowsApiFailure(int $status): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode($status);

        $handler = new MockHandler([
            new Response($status, ['Content-Type' => 'application/json'], '{"message":"Request failed."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->deleteAllFromOutputStream();
    }
}
