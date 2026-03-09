<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use MessagePack\MessagePack;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;

class WriteTest extends TestCase
{
    private ContainerApi $api;
    private MockHandler $handler;

    public function setUp(): void
    {
        $this->handler = new MockHandler();

        $client = new Client([
            'handler' => $this->handler,
        ]);

        $this->api = new ContainerApi(
            client: BaseClient::create($client),
        );
    }

    #[DataProvider('outputFileDataProvider')]
    public function testWriteBatchToFile(string $file): void
    {
        $items = $this->getItems();
        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->appendManyToFile($file, $items);

        $expectedPath = "/output/{$file}";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals([
            'data' => $items
        ], MessagePack::unpack($this->handler->getLastRequest()->getBody()->getContents()));
    }

    #[DataProvider('outputFileDataProvider')]
    public function testWriteItemToFile(string $file): void
    {
        $item = $this->getItems()[0];
        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->appendToFile($file, $item);

        $expectedPath = "/output/{$file}";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals([
            'data' => [$item]
        ], MessagePack::unpack($this->handler->getLastRequest()->getBody()->getContents()));
    }

    #[DataProvider('outputFileDataProvider')]
    public function testAppendToOutputFileRawPayload(string $file): void
    {
        $payload = [
            'meta' => '_',
            'data' => $this->getItems(),
        ];
        $json = json_encode($payload);

        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->appendToOutputFileRawPayload($file, $json);

        $expectedPath = "/output/{$file}";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals($payload, json_decode((string)$this->handler->getLastRequest()->getBody(), true));
    }

    #[DataProvider('outputFileDataProvider')]
    public function testWriteBatchToFileWithSeparator(string $file): void
    {
        $items = $this->getItems();
        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->appendManyToFile($file, $items, '***');

        $expectedPath = "/output/{$file}";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals([
            'meta' => ['separator' => '***'],
            'data' => $items
        ], MessagePack::unpack($this->handler->getLastRequest()->getBody()->getContents()));
    }

    #[DataProvider('outputFileDataProvider')]
    public function testWriteItemToFileWithSeparator(string $file): void
    {
        $item = $this->getItems()[0];
        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->appendToFile($file, $item, '***');

        $expectedPath = "/output/{$file}";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals([
            'meta' => ['separator' => '***'],
            'data' => [$item]
        ], MessagePack::unpack($this->handler->getLastRequest()->getBody()->getContents()));
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }

    public static function outputFileDataProvider(): array
    {
        return [
            ['output',],
            ['feedback',],
        ];
    }

    private function getItems(): array
    {
        return [
            [
                'id' => '1',
                'name' => 'one',
            ],
            [
                'id' => '2',
                'name' => 'two',
            ],
            [
                'id' => '3',
                'name' => 'three',
            ],
            [
                'id' => '4',
                'name' => 'four',
            ],
        ];
    }
}
