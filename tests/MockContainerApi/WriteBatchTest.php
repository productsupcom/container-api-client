<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\MockContainerApi;

use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;

class WriteBatchTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    public function testManyFlatDataIsWrittenToOutput(): void
    {
        $items = $this->getTestItems();
        $this->api->appendManyToOutputFile(array_slice($items, 0, 3));
        $this->api->appendManyToFile('output', array_slice($items, 3));

        $this->assertEquals($items, $this->api->getOutputWrittenContent());
    }

    public function testManyFlatDataIsWrittenToFeedback(): void
    {
        $items = $this->getTestItems();
        $this->api->appendManyToFeedbackFile(array_slice($items, 0, 3));
        $this->api->appendManyToFile('feedback', array_slice($items, 3));

        $this->assertEquals($items, $this->api->getFeedbackWrittenContent());
    }

    public function testManyNestedDataIsWrittenToOutput(): void
    {
        $items = $this->getNestedTestItems();
        $this->api->appendManyToOutputFile(array_slice($items, 0, 1));
        $this->api->appendManyToFile('output', array_slice($items, 1));

        $this->assertEquals($this->getExpectedFlattenedItems(), $this->api->getOutputWrittenContent());
    }

    public function testManyNestedDataIsWrittenToFeedback(): void
    {
        $items = $this->getNestedTestItems();
        $this->api->appendManyToFeedbackFile(array_slice($items, 0, 1));
        $this->api->appendManyToFile('feedback', array_slice($items, 1));

        $this->assertEquals($this->getExpectedFlattenedItems(), $this->api->getFeedbackWrittenContent());
    }

    public function testSeparator(): void
    {
        $items = $this->getNestedTestItems();
        $this->api->appendManyToFile('feedback', $items, '-');

        $this->assertEquals($this->getExpectedFlattenedItems('-'), $this->api->getFeedbackWrittenContent());
    }

    public function testManyNestedDataIsCombinedInFeedback(): void
    {
        $items = $this->getNestedTestItems();
        unset($items[0]['id']);
        unset($items[1]['nested']);
        $this->api->appendManyToFeedbackFile($items);

        $this->assertEquals([
            [
                'id' => null,
                "nested_french" => 'un',
                "nested_english" => 'one',
            ],
            [
                'id' => '2',
                "nested_french" => null,
                "nested_english" => null,
            ],
        ], $this->api->getFeedbackWrittenContent());
    }

    public function testManyNestedDataIsCombinedInOutput(): void
    {
        $items = $this->getNestedTestItems();
        unset($items[0]['id']);
        unset($items[1]['nested']);
        $this->api->appendManyToOutputFile($items);

        $this->assertEquals([
            [
                'id' => null,
                "nested_french" => 'un',
                "nested_english" => 'one',
            ],
            [
                'id' => '2',
                "nested_french" => null,
                "nested_english" => null,
            ],
        ], $this->api->getOutputWrittenContent());
    }

    private function getNestedTestItems(): array
    {
        return [
            [
                'id' => '1',
                'nested' => [
                    'french' => 'un',
                    'english' => 'one',
                ]
            ],
            [
                'id' => '2',
                'nested' => [
                    'french' => 'deux',
                    'english' => 'two',
                ]
            ],
        ];
    }

    private function getExpectedFlattenedItems(string $separator = '_'): array
    {
        return [
            [
                'id' => '1',
                "nested{$separator}french" => 'un',
                "nested{$separator}english" => 'one',
            ],
            [
                'id' => '2',
                "nested{$separator}french" => 'deux',
                "nested{$separator}english" => 'two',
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
