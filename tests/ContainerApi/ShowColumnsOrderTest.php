<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;

class ShowColumnsOrderTest extends TestCase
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

    public function testShowColumnsOrderWhenResponseIs200(): void
    {
        $columnOrder = ['id', 'name', 'title'];
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => 'Successfully retrieved column order.',
                'data' => [
                    'order' => $columnOrder,
                ]
            ])),
        );

        $apiResponse = $this->api->showColumnsOrder();
        $this->assertEquals($columnOrder, $apiResponse);

        $expectedPath = "/exports/columns-order";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testShowColumnsOrderWhenResponseIs204(): void
    {
        $this->handler->append(
            new Response(204),
        );

        $apiResponse = $this->api->showColumnsOrder();
        $this->assertNull($apiResponse);

        $expectedPath = "/exports/columns-order";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
