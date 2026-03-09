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
use Productsup\CDE\ContainerApi\Exception\SaveAsyncFeedbackConfigFailed;

class SaveAsyncFeedbackConfigTest extends TestCase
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

    public function testSaveAsyncFeedbackConfigWhenResponseIs201(): void
    {
        $successMessage = 'Async feedback config saved successfully.';
        $this->handler->append(
            new Response(201, $this->json(), json_encode([
                'message' => $successMessage,
            ])),
        );

        $connectorConfig = ['config1' => 'value1', 'config2' => 'value2'];

        $apiResponse = $this->api->saveAsyncFeedbackConfig($connectorConfig);
        $this->assertEquals($successMessage, $apiResponse);

        $expectedPath = "/async-feedback-config";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testSaveAsyncFeedbackConfigWhenResponseIs400(): void
    {
        $this->expectException(SaveAsyncFeedbackConfigFailed::class);
        $this->expectExceptionMessage('Failed to save async feedback config.');

        $this->handler->append(
            new Response(400, $this->json(), json_encode([
                'errors' => [
                    'connectorConfig' => 'This value should not be blank.'
                ],
            ])),
        );

        $this->api->saveAsyncFeedbackConfig(connectorConfig: []);
    }

    public function testSaveAsyncFeedbackConfigWhenResponseIs500(): void
    {
        $this->expectException(ApiFailureException::class);

        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $connectorConfig = ['config1' => 'value1', 'config2' => 'value2'];

        $this->api->saveAsyncFeedbackConfig($connectorConfig);
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
