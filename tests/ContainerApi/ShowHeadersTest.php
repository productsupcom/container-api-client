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

class ShowHeadersTest extends TestCase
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

    public function testShowHeaders(): void
    {
        $file = 'new';
        $this->handler->append(
            new Response(200, $this->json(), \json_encode([
                'message' => '',
                'data' => [
                    'id',
                    'name',
                    '___column',
                ],
            ])),
        );

        $apiResponse = $this->api->showHeaders($file);
        $this->assertEquals([
            'id',
            'name',
            '___column',
        ], $apiResponse);

        $expectedPath = "/items/{$file}/headers";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testEmptyHeaders(): void
    {
        $file = 'modified';
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => '',
                'data' => [],
            ])),
        );

        $apiResponse = $this->api->showHeaders($file);
        $this->assertEquals([], $apiResponse);

        $expectedPath = "/items/{$file}/headers";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testShowHeadersThrowsException(): void
    {
        $this->expectException(ApiFailureException::class);
        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->showHeaders('input');
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
