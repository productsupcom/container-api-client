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
use Productsup\CDE\ContainerApi\Exception\LogFailed;

class SendLogTest extends TestCase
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
    public function testSendsLogWithLogMethodAndContext(
        string $method,
        string $message,
        \Exception $context,
        array $expected,
    ): void {
        $this->handler->append(
            new Response(201, $this->json(), '{}'),
        );

        $this->api->sendLog($method, $message, ['exception' => $context]);
        $this->assertEquals("/activity/logs/{$method}", $this->handler->getLastRequest()->getUri()->getPath());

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

        $this->api->sendLog($method, $message, ['exception' => $context]);
        $this->assertEquals("/activity/logs/{$method}", $this->handler->getLastRequest()->getUri()->getPath());

        $body = json_decode((string)$this->handler->getLastRequest()->getBody(), true);

        $this->assertEquals($expected['message'], $body['message']);

        foreach ($expected['context']['exception'] as $key => $value) {
            $this->assertStringContainsString((string)$value, (string)$body['context']['exception'][$key]);
        }
    }

    public function testSendLogWithTooManyRequestsThrowsLogFailed(): void
    {
        self::expectException(LogFailed::class);
        self::expectExceptionCode(429);

        $this->handler->append(
            new Response(429, $this->json(), '{"message":"Logs rate limit exceeded."}'),
        );

        $this->api->sendLog('info', 'message in the log');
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
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendLogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendLogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendLogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendLogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendLogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendLogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendLogTest.php',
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
                            'file'    => '/cde/cde-client-container-api/tests/ContainerApi/SendLogTest.php',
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
