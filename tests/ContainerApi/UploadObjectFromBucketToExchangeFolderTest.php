<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\UploadObjectFromExchangeFolderToBucketFailed;

class UploadObjectFromBucketToExchangeFolderTest extends TestCase
{
    private ContainerApi $api;
    private MockHandler $handler;

    public function setUp(): void
    {
        $this->handler = new MockHandler();

        $client = new Client([
            'handler' => $this->handler,
        ]);

        $this->api = new ContainerApi(BaseClient::create($client));
    }

    public function testUploadSuccessfully(): void
    {
        $this->handler->append(
            new Response(202, $this->json(), json_encode([
                'message' => 'successful operation.',
            ])),
        );

        $response = $this->api->uploadObjectFromExchangeFolderToBucket('path-to-local-file.txt', 'remote-key.txt');
        $this->assertEquals('successful operation.', $response);
        $this->assertEquals('/buckets/exchange/upload/remote-key.txt', $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals('{"source_file":"path-to-local-file.txt"}', $this->handler->getLastRequest()->getBody()->getContents());
    }

    public function testCatchException(): void
    {
        $this->expectException(UploadObjectFromExchangeFolderToBucketFailed::class);

        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->uploadObjectFromExchangeFolderToBucket('local-file', 'remote-key');
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
