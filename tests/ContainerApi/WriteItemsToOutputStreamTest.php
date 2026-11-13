<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;

final class WriteItemsToOutputStreamTest extends TestCase
{
    #[DataProvider('writeItemsDataProvider')]
    public function testWriteItemsToOutputStreamWithSuccessfulResponseSendsItems(string $writeMethod, string $httpMethod): void
    {
        $handler = new MockHandler([new Response(202)]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->$writeMethod(Utils::streamFor('{"id":"1","name":"one"}' . "\n"));

        $request = $handler->getLastRequest();
        self::assertSame($httpMethod, $request->getMethod());
        self::assertSame('/stream-api/output-stream/items', $request->getUri()->getPath());
        self::assertSame('application/x-ndjson', $request->getHeaderLine('Content-Type'));
        self::assertSame('{"id":"1","name":"one"}' . "\n", (string) $request->getBody());
    }

    #[DataProvider('writeItemsErrorStatusDataProvider')]
    public function testWriteItemsToOutputStreamWithFailedResponseThrowsApiFailure(string $writeMethod, int $status): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode($status);

        $handler = new MockHandler([
            new Response($status, ['Content-Type' => 'application/json'], '{"message":"Request failed."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        $containerApi->$writeMethod(Utils::streamFor('{"id":"1","name":"one"}' . "\n"));
    }

    public static function writeItemsDataProvider(): array
    {
        return [
            'create items'  => ['writeCreateItemsToOutputStream', 'POST'],
            'update items'  => ['writeUpdateItemsToOutputStream', 'PATCH'],
            'replace items' => ['writeReplaceItemsToOutputStream', 'PUT'],
            'delete items'  => ['writeDeleteItemsToOutputStream', 'DELETE'],
        ];
    }

    public static function writeItemsErrorStatusDataProvider(): array
    {
        return [
            'create items, client error'  => ['writeCreateItemsToOutputStream', 400],
            'create items, server error'  => ['writeCreateItemsToOutputStream', 503],
            'update items, client error'  => ['writeUpdateItemsToOutputStream', 400],
            'update items, server error'  => ['writeUpdateItemsToOutputStream', 503],
            'replace items, client error' => ['writeReplaceItemsToOutputStream', 400],
            'replace items, server error' => ['writeReplaceItemsToOutputStream', 503],
            'delete items, client error'  => ['writeDeleteItemsToOutputStream', 400],
            'delete items, server error'  => ['writeDeleteItemsToOutputStream', 503],
        ];
    }
}
