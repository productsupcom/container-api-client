<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\MockContainerApi;

use PHPUnit\Framework\Attributes\DataProvider;
use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;

class LogTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    #[DataProvider('dataSendLogWithLevel')]
    public function testSendsLogWithMethodAndContext(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->api->$method($message, ['exception' => $context]);
        $this->assertCount(1, $this->api->getLogStrings());
        $this->assertCount(1, $this->api->getLogs());
        $this->assertStringContainsString($expected['message'], $this->api->getLogsAggregated());

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$this->api->getLogs()[0]['context']['exception'][$key]);
        }
    }

    #[DataProvider('dataSendLogWithLevel')]
    public function testSendsLogWithLogMethodAndContext(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->api->log($method, $message, ['exception' => $context]);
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
        $this->api->log($method, $message, ['exception' => $context]);
        $this->api->log($method, $message, ['exception' => $context]);
        $this->api->log($method, $message, ['exception' => $context]);

        $this->assertCount(3, $this->api->getLogStrings());
        $this->assertCount(3, $this->api->getLogs());
        $this->assertStringContainsString(implode(PHP_EOL, array_fill(0, 3, $expected['message'])), $this->api->getLogsAggregated());

        foreach (range(0, 2) as $line) {
            foreach ($expected['context']['exception'] as $key => $value) {
                $this->assertStringContainsString((string)$value, (string)$this->api->getLogs()[$line]['context']['exception'][$key]);
            }
        }
    }

    #[DataProvider('dataSendLogWithLevel')]
    public function testSeveralMessagesWithMethod(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->api->$method($message, ['exception' => $context]);
        $this->api->$method($message, ['exception' => $context]);
        $this->api->$method($message, ['exception' => $context]);

        $this->assertCount(3, $this->api->getLogStrings());
        $this->assertCount(3, $this->api->getLogs());
        $this->assertStringContainsString(implode(PHP_EOL, array_fill(0, 3, $expected['message'])), $this->api->getLogsAggregated());

        foreach (range(0, 2) as $line) {
            foreach ($expected['context']['exception'] as $key => $value) {
                $this->assertStringContainsString((string)$value, (string)$this->api->getLogs()[$line]['context']['exception'][$key]);
            }
        }
    }

    #[DataProvider('reportDataProvider')]
    public function testReport(array $expected, array $input): void
    {
        $this->api->report('Will be overwritten', ['this' => 'as well']);
        $this->api->report(...$input);
        $this->assertCount(0, $this->api->getLogStrings());
        $this->assertCount(0, $this->api->getLogs());

        $this->assertSame($expected, $this->api->getReport());
    }

    #[DataProvider('reportDataProvider')]
    public function testReportWithLogMethod(array $expected, array $input): void
    {
        $this->api->log('report', 'Will be overwritten', ['this' => 'as well']);
        $this->api->log('report', ...$input);
        $this->assertCount(0, $this->api->getLogStrings());
        $this->assertCount(0, $this->api->getLogs());

        $this->assertSame($expected, $this->api->getReport());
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
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'success',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'SUCCESS: message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/MockContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function reportDataProvider(): array
    {
        return [
            [
                'expected' => [
                    'Message' => 'short message from direct method',
                    'context' => 'in context',
                    'type' => 'assoc array',
                ],
                'input' => [
                    'message' => 'short message from direct method',
                    'context' => ['context' => 'in context', 'type' => 'assoc array']
                ]
            ]
        ];
    }
}
