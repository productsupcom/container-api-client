<?php

declare(strict_types=1);

namespace ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\Exception\NotificationFailed;

class SendNotificationTest extends TestCase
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

    #[DataProvider('dataSendNotificationWithLevel')]
    public function testSendsNotificationWithNotificationMethodAndContext(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->sendNotification($method, $message, ['exception' => $context]);
        $this->assertEquals("/activity/notifications/{$method}", $this->handler->getLastRequest()->getUri()->getPath());

        $body = json_decode((string)$this->handler->getLastRequest()->getBody(), true);

        $this->assertEquals($expected['message'], $body['message']);

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$body['context']['exception'][$key]);
        }
    }

    #[DataProvider('dataSendNotificationWithLevel')]
    public function testSendsNotificationThrowException(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->expectException(NotificationFailed::class);
        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->sendNotification($method, $message, ['exception' => $context]);
        $this->assertEquals("/activity/notifications/{$method}", $this->handler->getLastRequest()->getUri()->getPath());

        $body = json_decode((string)$this->handler->getLastRequest()->getBody(), true);

        $this->assertEquals($expected['message'], $body['message']);

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$body['context']['exception'][$key]);
        }
    }

    public function testSendNotificationWithTooManyRequestsThrowsNotificationFailed(): void
    {
        self::expectException(NotificationFailed::class);
        self::expectExceptionCode(429);

        $this->handler->append(
            new Response(429, $this->json(), '{"message":"Notifications rate limit exceeded."}'),
        );

        $this->api->sendNotification('info', 'notification message');
    }

    public static function dataSendNotificationWithLevel(): array
    {
        return [
            [
                'method'   => 'info',
                'message'  => 'notification message',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'notification message',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'notice',
                'message'  => 'notification message',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'notification message',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'warning',
                'message'  => 'notification message',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'notification message',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'error',
                'message'  => 'notification message',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'notification message',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'success',
                'message'  => 'notification message',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'notification message',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
        ];
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
