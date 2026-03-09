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
use Productsup\CDE\ContainerApi\Model\Classification;

class ClassificationListTest extends TestCase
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

    public function testFetchClassificationList(): void
    {
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => 'successful operation.',
                'data' => [
                    [
                        'classification-id' => 111,
                        'classification-path' => 'First category',
                    ],
                    [
                        'classification-id' => 222,
                        'classification-path' => 'Second category',
                    ],
                ],
            ])),
        );

        $response = $this->api->listClassifications();

        $this->assertEquals('/csa-classifications', $this->handler->getLastRequest()->getUri()->getPath());

        /** @var Classification[] $response */
        foreach ($response as $classification) {
            $this->assertInstanceOf(Classification::class, $classification);
        }

        $this->assertEquals($response[0]->id(), 111);
        $this->assertEquals($response[0]->path(), 'First category');

        $this->assertEquals($response[1]->id(), 222);
        $this->assertEquals($response[1]->path(), 'Second category');
    }

    public function testFetchPendingFromInternalStorageThrowException(): void
    {
        $this->expectException(ApiFailureException::class);

        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->listClassifications();

        $this->assertEquals('/csa-classifications', $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testAddClassificationPathQueryParameter(): void
    {
        $this->handler->append(
            new Response(200, $this->json(), json_encode([])),
        );

        $this->api->listClassifications(['classification-path' => '___some_path']);

        $this->assertEquals('/csa-classifications', $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals('classification-path=___some_path', $this->handler->getLastRequest()->getUri()->getQuery());
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
