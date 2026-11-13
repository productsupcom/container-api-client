<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;

class SaveEventLogTest extends TestCase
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

    public function testSuccess(): void
    {
        $this->handler->append(
            new Response(201, ['Content-Type' => 'application/json'], '{}'),
        );

        $payload = [
            'additional_user_info' => [],
            'events' => [],
        ];
        $this->api->saveEventLogRawPayload(json_encode($payload));

        $expectedPath = "/activity/event-logs";
        $this->assertEquals($expectedPath, $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals($payload, json_decode((string)$this->handler->getLastRequest()->getBody(), true));
    }

    #[TestWith([400], 'client error')]
    #[TestWith([503], 'server error')]
    public function testSaveEventLogRawPayloadWithFailedResponseThrowsApiFailure(int $status): void
    {
        self::expectException(ApiFailureException::class);
        self::expectExceptionCode($status);

        $this->handler->append(
            new Response($status, ['Content-Type' => 'application/json'], '{"message":"Request failed."}'),
        );

        $this->api->saveEventLogRawPayload('{"additional_user_info":[],"events":[]}');
    }
}
