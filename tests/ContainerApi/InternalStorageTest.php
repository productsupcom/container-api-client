<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;
use Productsup\CDE\ContainerApi\Exception\ProcessNotFoundException;
use Productsup\CDE\ContainerApi\Exception\StoreFileFailed;
use Productsup\CDE\ContainerApi\Model\Process;

class InternalStorageTest extends TestCase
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

    public function testSendToInternalStorage(): void
    {
        $this->handler->append(
            new Response(202, $this->json(), '{"data":{"id":"some-uuid"}}'),
        );

        $response = $this->api->storeToInternalStorage('local.txt', 'remote.txt');

        $this->assertEquals('/storage/internal', $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals([
            'source_file' => 'local.txt',
            'remote_file' => 'remote.txt',
        ], json_decode((string)$this->handler->getLastRequest()->getBody(), true));

        $this->assertIsString($response);
        $this->assertSame('some-uuid', $response);
    }

    public function testSendToInternalStorageThrowException(): void
    {
        $this->expectException(StoreFileFailed::class);

        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->storeToInternalStorage('local.txt', 'remote.txt');

        $this->assertEquals('/storage/internal', $this->handler->getLastRequest()->getUri()->getPath());
        $this->assertEquals([
            'source_file' => 'local.txt',
            'remote_file' => 'remote.txt',
        ], json_decode((string)$this->handler->getLastRequest()->getBody(), true));
    }

    public function testFetchFromInternalStorage(): void
    {
        $this->handler->append(
            new Response(
                200,
                $this->json(),
                json_encode([
                'data' => [
                    'id'                => 'some-uuid',
                    'exit-code'         => null,
                    'seconds-remaining' => 210,
                    'status'            => 'running',
                ]
            ], JSON_THROW_ON_ERROR)
            ),
        );

        $response = $this->api->showProcess('uuid');

        $this->assertEquals('/processes/uuid', $this->handler->getLastRequest()->getUri()->getPath());

        $this->assertInstanceOf(Process::class, $response);
        $this->assertSame('some-uuid', $response->getId());
        $this->assertEquals(210, $response->getRemainingSeconds());
        $this->assertNull($response->getExitCode());
        $this->assertSame('running', $response->getStatus());
    }

    public function testFetchFromInternalStorageNotFound(): void
    {
        $this->expectException(ProcessNotFoundException::class);

        $this->handler->append(
            new Response(404, $this->json(), '{}'),
        );

        $this->api->showProcess('uuid');

        $this->assertEquals('/processes/uuid', $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testFetchFromInternalStorageThrowException(): void
    {
        $this->expectException(ApiFailureException::class);

        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->showProcess('uuid');

        $this->assertEquals('/processes/uuid', $this->handler->getLastRequest()->getUri()->getPath());
    }

    public function testFetchPendingFromInternalStorage(): void
    {
        $this->handler->append(
            new Response(
                200,
                $this->json(),
                json_encode([
                'data' => [
                    [
                        'id'                => 'some-uuid1',
                        'exit-code'         => 1,
                        'seconds-remaining' => 111,
                        'status'            => 'running',
                    ],
                    [
                        'id'                => 'some-uuid2',
                        'exit-code'         => 2,
                        'seconds-remaining' => 222,
                        'status'            => 'running',
                    ],
                ]
            ], JSON_THROW_ON_ERROR)
            ),
        );

        $response = $this->api->listPendingProcesses();

        $this->assertEquals('/processes/pending', $this->handler->getLastRequest()->getUri()->getPath());

        $this->assertIsArray($response);
        $this->assertCount(2, $response);
        foreach ($response as $key => $item) {
            $this->assertInstanceOf(Process::class, $item);
            $i = $key + 1;
            $this->assertSame("some-uuid{$i}", $item->getId());
            $this->assertEquals("{$i}{$i}{$i}", $item->getRemainingSeconds());
            $this->assertEquals($i, $item->getExitCode());
            $this->assertSame('running', $item->getStatus());
        }
    }

    public function testFetchPendingFromInternalStorageThrowException(): void
    {
        $this->expectException(ApiFailureException::class);

        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->listPendingProcesses();

        $this->assertEquals('/processes/pending', $this->handler->getLastRequest()->getUri()->getPath());
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
