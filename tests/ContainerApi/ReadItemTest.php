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
use Productsup\CDE\ContainerApi\Exception\FileNotFoundException;

class ReadItemTest extends TestCase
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

    #[DataProvider('inputFileDataProvider')]
    public function testYieldFromFile(string $file): void
    {
        $this->handler->append(
            new Response(200, $this->json(), '{}'),
            new Response(200, $this->json(), json_encode([
                'data' => [
                    'id' => '1',
                    'name' => 'one',
                ]
            ])),
            new Response(200, $this->json(), json_encode([
                'data' => [
                    'id' => '2',
                    'name' => 'two',
                ]
            ])),
            new Response(204, $this->json(), '{}'),
        );

        $this->assertEquals(
            [
                [
                    'id' => '1',
                    'name' => 'one',
                ],
                [
                    'id' => '2',
                    'name' => 'two',
                ],
            ],
            iterator_to_array($this->api->yieldFromFile($file))
        );

        $this->assertEquals("/input/{$file}/next", $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertStringNotContainsString('show-hidden=0', $this->handler->getLastRequest()->getUri()->getQuery());
    }

    #[DataProvider('inputFileDataProvider')]
    public function testYieldFromFileWithClassificationIdQueryParam(string $file): void
    {
        $this->handler->append(
            new Response(200, $this->json(), '{}'),
            new Response(200, $this->json(), json_encode([
                'data' => [
                    'id' => '1',
                    'name' => 'one',
                ]
            ])),
            new Response(200, $this->json(), json_encode([
                'data' => [
                    'id' => '2',
                    'name' => 'two',
                ]
            ])),
            new Response(204, $this->json(), '{}'),
        );

        $this->assertEquals(
            [
                [
                    'id' => '1',
                    'name' => 'one',
                ],
                [
                    'id' => '2',
                    'name' => 'two',
                ],
            ],
            iterator_to_array($this->api->yieldFromFile($file, ['classification-id' => 123]))
        );

        $this->assertEquals("/input/{$file}/next", $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals('classification-id=123', $this->handler->getLastRequest()->getUri()->getQuery());
        $this->assertStringNotContainsString('show-hidden=0', $this->handler->getLastRequest()->getUri()->getQuery());
    }

    #[DataProvider('inputFileDataProvider')]
    public function testNextFromFile(string $file): void
    {
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'data' => [
                    'id' => '1',
                    'name' => 'one',
                ]
            ])),
        );

        $this->assertEquals([
            'id' => '1',
            'name' => 'one',
        ], $this->api->nextFromFile($file)->getData());

        $this->assertEquals("/input/{$file}/next", $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertStringNotContainsString('show-hidden=0', $this->handler->getLastRequest()->getUri()->getQuery());
    }

    #[DataProvider('inputFileDataProvider')]
    public function testShowHiddenHasTrueValue(string $file): void
    {
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'data' => [
                    'id' => '1',
                    'name' => 'one',
                ]
            ])),
        );

        $this->assertEquals([
            'id' => '1',
            'name' => 'one',
        ], $this->api->nextFromFile($file, ['show-hidden' => false])->getData());

        $this->assertEquals("/input/{$file}/next", $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals('show-hidden=0', $this->handler->getLastRequest()->getUri()->getQuery());
    }

    #[DataProvider('inputFileDataProvider')]
    public function testShowHiddenHasFalseValue(string $file): void
    {
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'data' => [
                    'id' => '1',
                    'name' => 'one',
                ]
            ])),
        );

        $this->assertEquals([
            'id' => '1',
            'name' => 'one',
        ], $this->api->nextFromFile($file, ['show-hidden' => true])->getData());

        $this->assertEquals("/input/{$file}/next", $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals('show-hidden=1', $this->handler->getLastRequest()->getUri()->getQuery());
    }

    #[DataProvider('inputFileDataProvider')]
    public function testAddClassificationIdToQueryParameters(string $file): void
    {
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'data' => [
                    'id' => '1',
                    'name' => 'one',
                ]
            ])),
        );

        $this->assertEquals([
            'id' => '1',
            'name' => 'one',
        ], $this->api->nextFromFile($file, ['show-hidden' => true, 'classification-id' => 123])->getData());

        $this->assertEquals("/input/{$file}/next", $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals('show-hidden=1&classification-id=123', $this->handler->getLastRequest()->getUri()->getQuery());
    }

    public function testNextFromFileThrowFileNotFoundException(): void
    {
        $this->expectException(FileNotFoundException::class);
        $this->handler->append(
            new Response(404, $this->json(), '{}'),
        );

        $this->api->nextFromFile('file')->getData();
    }

    public function testNextFromFileThrowApiFailureException(): void
    {
        $this->expectException(ApiFailureException::class);
        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->nextFromFile('file')->getData();
    }

    public function testNextFromFileWithBadRequestThrowsApiFailure(): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode(400);

        $this->handler->append(
            new Response(400, $this->json(), '{"message":"Bad request."}'),
        );

        $this->api->nextFromFile('input');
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
