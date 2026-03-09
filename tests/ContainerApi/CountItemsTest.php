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

class CountItemsTest extends TestCase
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

    public function testCountItemsFromFileTypeFull(): void
    {
        $file = 'input';
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => 'Items counted successfully.',
                'data' => [
                    'count' => 98765,
                ]
            ])),
        );

        $apiResponse = $this->api->countItemsFromFile($file);
        $this->assertEquals(98765, $apiResponse);

        $expectedPath = "/items/{$file}/count";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testCountItemsFromFileTypeNew(): void
    {
        $file = 'new';
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => 'Items counted successfully.',
                'data' => [
                    'count' => 98765,
                ]
            ])),
        );

        $apiResponse = $this->api->countItemsFromFile($file);
        $this->assertEquals(98765, $apiResponse);

        $expectedPath = "/items/{$file}/count";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testCountItemsFromFileTypeModified(): void
    {
        $file = 'modified';
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => 'Items counted successfully.',
                'data' => [
                    'count' => 98765,
                ]
            ])),
        );

        $apiResponse = $this->api->countItemsFromFile($file);
        $this->assertEquals(98765, $apiResponse);

        $expectedPath = "/items/{$file}/count";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testCountItemsFromFileTypeUnchanged(): void
    {
        $file = 'unchanged';
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => 'Items counted successfully.',
                'data' => [
                    'count' => 98765,
                ]
            ])),
        );

        $apiResponse = $this->api->countItemsFromFile($file);
        $this->assertEquals(98765, $apiResponse);

        $expectedPath = "/items/{$file}/count";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testCountItemsFromFileTypeDeleted(): void
    {
        $file = 'deleted';
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => 'Items counted successfully.',
                'data' => [
                    'count' => 98765,
                ]
            ])),
        );

        $apiResponse = $this->api->countItemsFromFile($file);
        $this->assertEquals(98765, $apiResponse);

        $expectedPath = "/items/{$file}/count";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testCountItemsFromFileRespondsWithNull(): void
    {
        $this->handler->append(
            new Response(200, $this->json(), json_encode([
                'message' => 'Items counted successfully.',
            ])),
        );

        $apiResponse = $this->api->countItemsFromFile('input');
        $this->assertEquals(0, $apiResponse);
    }

    public function testCountItemsFromFileTypeThrowsException(): void
    {
        $this->expectException(ApiFailureException::class);
        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->countItemsFromFile('input');
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
