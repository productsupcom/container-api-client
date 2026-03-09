<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\MockContainerApi;

use Productsup\CDE\ContainerApi\Exception\ProcessNotFoundException;
use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\Model\Process;
use Ramsey\Uuid\Uuid;

class InternalStorageTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    public function testCanStartProcess(): void
    {
        $exception = new \Exception('It will fail');

        $response1 = $this->api->storeToInternalStorage('local.txt', 'remote.txt');
        $this->assertIsString($response1);
        $this->assertTrue(Uuid::isValid($response1));

        $this->api->appendProcessToInternalStorageResponse(
            'some-uuid2',
            new Process('some-uuid3', 'pending', null, 10),
            $exception
        );

        $response2 = $this->api->storeToInternalStorage('local.txt', 'remote.txt');
        $this->assertIsString($response2);
        $this->assertEquals('some-uuid2', $response2);

        $response3 = $this->api->storeToInternalStorage('local.txt', 'remote.txt');
        $this->assertIsString($response3);
        $this->assertEquals('some-uuid3', $response3);

        $this->expectExceptionObject($exception);
        $this->api->storeToInternalStorage('local.txt', 'remote.txt');
    }

    public function testCanShowProcess(): void
    {
        $this->api->appendProcessToInternalStorageResponse(
            new Process('some-uuid1', 'exited', 1, 10),
            new Process('some-uuid2', 'exited', 2, 20),
        );

        $response1 = $this->api->showProcess('uuid');
        $this->assertInstanceOf(Process::class, $response1);
        $this->assertSame('some-uuid1', $response1->getId());
        $this->assertEquals(10, $response1->getRemainingSeconds());
        $this->assertEquals(1, $response1->getExitCode());
        $this->assertSame('exited', $response1->getStatus());

        $response2 = $this->api->showProcess('uuid');
        $this->assertInstanceOf(Process::class, $response2);
        $this->assertSame('some-uuid2', $response2->getId());
        $this->assertEquals(20, $response2->getRemainingSeconds());
        $this->assertEquals(2, $response2->getExitCode());
        $this->assertSame('exited', $response2->getStatus());


        $this->expectException(ProcessNotFoundException::class);
        $this->api->showProcess('uuid');
    }

    public function testShowProcessThrowsException(): void
    {
        $exception = new \Exception('It will fail');
        $this->api->appendProcessToInternalStorageResponse($exception, );
        $this->expectExceptionObject($exception);

        $this->api->showProcess('uuid');
    }

    public function testCanListPendingProcesses(): void
    {
        $this->api->appendPendingProcessesToInternalStorageResponse([
            new Process('some-uuid1', 'exited', 1, 10),
            new Process('some-uuid2', 'exited', 2, 20),
        ]);

        $pendingProcesses = $this->api->listPendingProcesses();

        $process1 = $pendingProcesses[0];
        $this->assertInstanceOf(Process::class, $process1);
        $this->assertSame('some-uuid1', $process1->getId());
        $this->assertEquals(10, $process1->getRemainingSeconds());
        $this->assertEquals(1, $process1->getExitCode());
        $this->assertSame('exited', $process1->getStatus());

        $process2 = $pendingProcesses[1];
        $this->assertInstanceOf(Process::class, $process2);
        $this->assertSame('some-uuid2', $process2->getId());
        $this->assertEquals(20, $process2->getRemainingSeconds());
        $this->assertEquals(2, $process2->getExitCode());
        $this->assertSame('exited', $process2->getStatus());

        $this->assertEmpty($this->api->listPendingProcesses());
        $this->assertEmpty($this->api->listPendingProcesses());
    }


    public function testListPendingProcessesThrowsException(): void
    {
        $exception = new \Exception('It will fail');
        $this->api->appendPendingProcessesToInternalStorageResponse($exception, );
        $this->expectExceptionObject($exception);

        $this->api->listPendingProcesses();
    }
}
