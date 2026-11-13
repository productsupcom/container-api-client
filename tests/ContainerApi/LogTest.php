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
use Productsup\CDE\ContainerApi\Exception\LogFailed;

class LogTest extends TestCase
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

    #[DataProvider('dataSendLogWithLevel')]
    public function testSendsLogWithMethodAndContext(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->$method($message, ['exception' => $context]);
        $this->assertEquals("/logs/{$method}", $this->handler->getLastRequest()->getUri()->getPath());

        $body = json_decode((string)$this->handler->getLastRequest()->getBody(), true);

        $this->assertEquals($expected['message'], $body['message']);

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$body['context']['exception'][$key]);
        }
    }

    #[DataProvider('dataSendLogWithLevel')]
    public function testSendsLogWithLogMethodAndContext(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->log($method, $message, ['exception' => $context]);
        $this->assertEquals("/logs/{$method}", $this->handler->getLastRequest()->getUri()->getPath());

        $body = json_decode((string)$this->handler->getLastRequest()->getBody(), true);

        $this->assertEquals($expected['message'], $body['message']);

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$body['context']['exception'][$key]);
        }
    }

    #[DataProvider('dataSendLogWithLevel')]
    public function testSendsLogThrowException(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->expectException(LogFailed::class);
        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->log($method, $message, ['exception' => $context]);
        $this->assertEquals("/logs/{$method}", $this->handler->getLastRequest()->getUri()->getPath());

        $body = json_decode((string)$this->handler->getLastRequest()->getBody(), true);

        $this->assertEquals($expected['message'], $body['message']);

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$body['context']['exception'][$key]);
        }
    }

    public function testLogWithTooManyRequestsThrowsLogFailed(): void
    {
        self::expectException(LogFailed::class);
        self::expectExceptionCode(429);

        $this->handler->append(
            new Response(429, $this->json(), '{"message":"Logs rate limit exceeded."}'),
        );

        $this->api->log('info', 'message in the log');
    }

    public static function dataSendLogWithLevel(): array
    {
        return [
            [
                'method'   => 'debug',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'info',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'notice',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'warning',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'error',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'critical',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'alert',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'emergency',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'success',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
                        ],
                    ],
                ],
            ],
            [
                'method'   => 'report',
                'message'  => 'message in the log',
                'context'  => new \Exception('exception message'),
                'expected' => [
                    'message' => 'message in the log',
                    'context' => [
                        'exception' => [
                            'class'   => 'Exception',
                            'message' => 'exception message',
                            'code'    => 0,
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/LogTest.php',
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
