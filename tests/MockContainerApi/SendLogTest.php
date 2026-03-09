<?php

declare(strict_types=1);

namespace MockContainerApi;

use PHPUnit\Framework\Attributes\DataProvider;
use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;

class SendLogTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    #[DataProvider('dataSendLogWithLevel')]
    public function testSendsLogWithLogMethodAndContext(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->api->sendLog($method, $message, ['exception' => $context]);
        $this->assertCount(1, $this->api->getLogStrings());
        $this->assertCount(1, $this->api->getLogs());
        $this->assertStringContainsString($expected['message'], $this->api->getLogsAggregated());

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$this->api->getLogs()[0]['context']['exception'][$key]);
        }
    }

    #[DataProvider('dataSendLogWithLevel')]
    public function testSeveralMessages(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->api->sendLog($method, $message, ['exception' => $context]);
        $this->api->sendLog($method, $message, ['exception' => $context]);
        $this->api->sendLog($method, $message, ['exception' => $context]);

        $this->assertCount(3, $this->api->getLogStrings());
        $this->assertCount(3, $this->api->getLogs());
        $this->assertStringContainsString(implode(PHP_EOL, array_fill(0, 3, $expected['message'])), $this->api->getLogsAggregated());

        foreach (range(0, 2) as $line) {
            foreach ($expected['context']['exception'] as $key => $value) {
                $this->assertStringContainsString((string)$value, (string)$this->api->getLogs()[$line]['context']['exception'][$key]);
            }
        }
    }

    public static function dataSendLogWithLevel(): array
    {
        return [
            [
                'method'   => 'debug',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'DEBUG: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendLogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'info',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'INFO: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendLogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'notice',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'NOTICE: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendLogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'warning',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'WARNING: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendLogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'error',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'ERROR: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendLogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'critical',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'CRITICAL: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendLogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'alert',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'ALERT: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendLogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'emergency',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'EMERGENCY: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/SendLogTest.php',
                        ],
                    ],
                ],
            ],
        ];
    }
}
