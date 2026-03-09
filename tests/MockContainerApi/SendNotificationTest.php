<?php

declare(strict_types=1);

namespace MockContainerApi;

use PHPUnit\Framework\Attributes\DataProvider;
use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;

class SendNotificationTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    #[DataProvider('dataSendNotificationWithLevel')]
    public function testSendsNotificationWithLogMethodAndContext(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->api->sendNotification($method, $message, ['exception' => $context]);
        $this->assertCount(1, $this->api->getNotificationStrings());
        $this->assertCount(1, $this->api->getNotifications());
        $this->assertStringContainsString($expected['message'], $this->api->getNotificationsAggregated());

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$this->api->getNotifications()[0]['context']['exception'][$key]);
        }
    }

    #[DataProvider('dataSendNotificationWithLevel')]
    public function testSeveralMessages(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->api->sendNotification($method, $message, ['exception' => $context]);
        $this->api->sendNotification($method, $message, ['exception' => $context]);
        $this->api->sendNotification($method, $message, ['exception' => $context]);

        $this->assertCount(3, $this->api->getNotificationStrings());
        $this->assertCount(3, $this->api->getNotifications());
        $this->assertStringContainsString(implode(PHP_EOL, array_fill(0, 3, $expected['message'])), $this->api->getNotificationsAggregated());

        foreach (range(0, 2) as $line) {
            foreach ($expected['context']['exception'] as $key => $value) {
                $this->assertStringContainsString((string)$value, (string)$this->api->getNotifications()[$line]['context']['exception'][$key]);
            }
        }
    }

    public static function dataSendNotificationWithLevel(): array
    {
        return [
            [
                'method'   => 'info',
                'message'  => 'notification int the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'INFO: notification int the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'notice',
                'message'  => 'notification int the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'NOTICE: notification int the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'warning',
                'message'  => 'notification int the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'WARNING: notification int the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'error',
                'message'  => 'notification int the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'ERROR: notification int the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'success',
                'message'  => 'notification int the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'SUCCESS: notification int the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendNotificationTest.php',
                        ],
                    ],
                ],
            ],
        ];
    }
}
