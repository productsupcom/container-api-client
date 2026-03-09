<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\MockContainerApi;

use PHPUnit\Framework\Attributes\DataProvider;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;
use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;

class ReadBatchTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    #[DataProvider('readBatchFromFileDataProvider')]
    public function testRestartBatchFromFile(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);

        $res = $this->api->$methodYield(3);

        $this->assertEquals(array_slice($items, 0, 3), $res->current());
        $res->next();
        $this->assertEquals(array_slice($items, 3), $res->current());

        $res = $this->api->$methodYield(2);

        $this->assertEquals(array_slice($items, 0, 2), $res->current());
        $res->next();
        $this->assertEquals(array_slice($items, 2, 2), $res->current());
    }

    #[DataProvider('readBatchFromFileDataProvider')]
    public function testYieldBatchFromFileSpecific(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);
        $res = $this->api->$methodYield(3);

        $this->assertEquals(array_slice($items, 0, 3), $res->current());
        $res->next();
        $this->assertEquals(array_slice($items, 3), $res->current());
    }

    #[DataProvider('readBatchFromFileDataProvider')]
    public function testYieldBatchFromFileWithException(string $methodYield, string $file): void
    {
        $exception = new ApiFailureException('exception');
        $this->expectExceptionObject($exception);

        $items = $this->getTestItems();
        $items[2] = $exception;
        $this->api->appendItemsInFile($file, ...$items);

        iterator_to_array($this->api->$methodYield(3));
    }

    #[DataProvider('readBatchFromFileDataProvider')]
    public function testYieldBatchFromFileWithEmptyData(string $methodYield, string $file): void
    {
        $this->assertEmpty(iterator_to_array($this->api->$methodYield(3)));
        $this->assertEmpty(iterator_to_array($this->api->yieldBatchFromFile($file, ['size' => 3])));
        $this->assertNull($this->api->nextBatchFromFile($file, ['size' => 3]));
    }

    #[DataProvider('readBatchFromFileDataProvider')]
    public function testGenericMethod(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);
        $res = $this->api->yieldBatchFromFile($file, ['size' => 3]);

        $this->assertEquals(array_slice($items, 0, 3), $res->current());
        $res->next();
        $this->assertEquals(array_slice($items, 3), $res->current());
    }

    #[DataProvider('readBatchFromFileDataProvider')]
    public function testYieldBatchFromFileGenericWithException(string $methodYield, string $file): void
    {
        $exception = new ApiFailureException('exception');
        $this->expectExceptionObject($exception);

        $items = $this->getTestItems();
        $items[2] = $exception;
        $this->api->appendItemsInFile($file, ...$items);

        iterator_to_array($this->api->yieldBatchFromFile($file, ['size' => 3]));
    }

    #[DataProvider('readBatchFromFileDataProvider')]
    public function testNextBatchFromFile(string $methodYield, string $file): void
    {
        $items = $this->getTestItems();
        $this->api->appendItemsInFile($file, ...$items);

        $this->assertEquals(
            array_slice($items, 0, 3),
            $this->api->nextBatchFromFile($file, ['size' => 3])->getData()
        );
        $this->assertEquals(
            array_slice($items, 3),
            $this->api->nextBatchFromFile($file, ['size' => 3])->getData()
        );
    }

    #[DataProvider('readBatchFromFileDataProvider')]
    public function testNextBatchFromFileWithExecption(string $methodYield, string $file): void
    {
        $exception = new ApiFailureException('exception');
        $this->expectExceptionObject($exception);

        $items = $this->getTestItems();
        $items[2] = $exception;
        $this->api->appendItemsInFile($file, ...$items);

        $this->api->nextBatchFromFile($file, ['size' => 3]);
    }

    public static function readBatchFromFileDataProvider(): array
    {
        return [
            [
                'yieldBatchFromInputFile',
                'input',
            ],
            [
                'yieldBatchFromNewFile',
                'new',
            ],
            [
                'yieldBatchFromModifiedFile',
                'modified',
            ],
            [
                'yieldBatchFromUnchangedFile',
                'unchanged',
            ],
            [
                'yieldBatchFromDeletedFile',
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
