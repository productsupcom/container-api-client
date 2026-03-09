<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;

class MiscTest extends TestCase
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

    public function testIsLive(): void
    {
        $this->handler->append(new Response(200, $this->json(), json_encode(['message' => 'pong'])), new Response(500));
        $this->assertTrue($this->api->isLive());
        $this->assertFalse($this->api->isLive());
    }

    #[DataProvider('inputFileDataProvider')]
    public function testRestartCursor(string $file): void
    {
        $expectedPath = "/input/{$file}/restart";
        $this->expectException(ApiFailureException::class);
        $this->handler->append(new Response(200, $this->json(), '{}'), new Response(500));

        $this->api->restartInputFileCursor($file);
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
        $this->api->restartInputFileCursor($file);
        $this->assertEquals(0, $this->handler->count());
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }

    public static function inputFileDataProvider(): array
    {
        return [
            ['input',],
            ['new',],
            ['modified',],
            ['unchanged',],
            ['deleted',],
        ];
    }
}
