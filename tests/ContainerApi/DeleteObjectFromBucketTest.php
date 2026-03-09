<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\DeleteObjectFromBucketFailed;

class DeleteObjectFromBucketTest extends TestCase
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

    public function testDeletedSuccessfully(): void
    {
        $this->handler->append(new Response(204, $this->json()), );

        $this->api->deleteObjectFromBucket('remote-key.txt');
        $this->assertEquals('/buckets/delete/remote-key.txt', $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testCatchException(): void
    {
        $this->expectException(DeleteObjectFromBucketFailed::class);

        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->deleteObjectFromBucket('remote-key.txt');
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
