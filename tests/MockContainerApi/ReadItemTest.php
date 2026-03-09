<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\MockContainerApi;

use PHPUnit\Framework\Attributes\DataProvider;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;
use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;

class ReadItemTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testRestartFromFile(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);

        foreach ($this->api->$methodYield() as $k => $actual) {
            $this->assertEquals($items[$k], $actual);
        }

        foreach ($this->api->$methodYield() as $k => $actual) {
            $this->assertEquals($items[$k], $actual);
        }
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testYieldFromFileSpecific(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);

        foreach ($this->api->$methodYield() as $k => $actual) {
            $this->assertEquals($items[$k], $actual);
        }
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testYieldFromFileWithException(string $methodYield, string $file): void
    {
        $exception = new ApiFailureException('exception');
        $this->expectExceptionObject($exception);

        $items = $this->getTestItems();
        $items[2] = $exception;
        $this->api->appendItemsInFile($file, ...$items);

        iterator_to_array($this->api->$methodYield());
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testYieldFromFileWithEmptyData(string $methodYield, string $file): void
    {
        $this->assertEmpty(iterator_to_array($this->api->$methodYield()));
        $this->assertEmpty(iterator_to_array($this->api->yieldFromFile($file)));
        $this->assertNull($this->api->nextFromFile($file));
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testGenericMethod(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);
        $res = $this->api->yieldFromFile($file);

        foreach ($this->api->$methodYield() as $k => $actual) {
            $this->assertEquals($items[$k], $actual);
        }
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testYieldBatchFromFileGenericWithException(string $methodYield, string $file): void
    {
        $exception = new ApiFailureException('exception');
        $this->expectExceptionObject($exception);

        $items = $this->getTestItems();
        $items[2] = $exception;
        $this->api->appendItemsInFile($file, ...$items);

        iterator_to_array($this->api->yieldFromFile($file));
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testNextFromFile(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);

        foreach ($items as $item) {
            $this->assertEquals($item, $this->api->nextFromFile($file)->getData());
        }
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testNextBatchFromFileWithExecption(string $methodYield, string $file): void
    {
        $exception = new ApiFailureException('exception');
        $this->expectExceptionObject($exception);

        $items = $this->getTestItems();
        $items[2] = $exception;
        $this->api->appendItemsInFile($file, ...$items);

        $this->api->nextFromFile($file);
        $this->api->nextFromFile($file);
        $this->api->nextFromFile($file);
    }

    #[DataProvider('readFromFileDataProvider')]
    public function testRestartCursor(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);

        $this->assertEquals($items[0], $this->api->nextFromFile($file)->getData());
        $this->api->restartInputFileCursor($file);
        $this->assertEquals($items[0], $this->api->nextFromFile($file)->getData());
    }

    public static function readFromFileDataProvider(): array
    {
        return [
            [
                'yieldFromInputFile',
                'input',
            ],
            [
                'yieldFromNewFile',
                'new',
            ],
            [
                'yieldFromModifiedFile',
                'modified',
            ],
            [
                'yieldFromUnchangedFile',
                'unchanged',
            ],
            [
                'yieldFromDeletedFile',
                'deleted',
            ],
        ];
    }

    private function getTestItems(): array
    {
        return [
            [
                'id' => '1',
                'name' => 'one',
            ],
            [
                'id' => '2',
                'name' => 'two',
            ],
            [
                'id' => '3',
                'name' => 'three',
            ],
            [
                'id' => '4',
                'name' => 'four',
            ],
        ];
    }
}
