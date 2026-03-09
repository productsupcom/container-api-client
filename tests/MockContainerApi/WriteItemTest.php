<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\MockContainerApi;

use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;

class WriteItemTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    public function testFlatDataIsWrittenToOutput(): void
    {
        $items = $this->getTestItems();
        $this->api->appendToOutputFile($items[0]);
        $this->api->appendToOutputFile($items[1]);
        $this->api->appendToFile('output', $items[2]);
        $this->api->appendToFile('output', $items[3]);

        $this->assertEquals($items, $this->api->getOutputWrittenContent());
    }

    public function testFlatDataIsWrittenToFeedback(): void
    {
        $items = $this->getTestItems();
        $this->api->appendToFeedbackFile($items[0]);
        $this->api->appendToFeedbackFile($items[1]);
        $this->api->appendToFile('feedback', $items[2]);
        $this->api->appendToFile('feedback', $items[3]);

        $this->assertEquals($items, $this->api->getFeedbackWrittenContent());
    }

    public function testNestedDataIsWrittenToOutput(): void
    {
        $items = $this->getNestedTestItems();
        $this->api->appendToOutputFile($items[0]);
        $this->api->appendToFile('output', $items[1]);

        $this->assertEquals($this->getExpectedFlattenedItems(), $this->api->getOutputWrittenContent());
    }

    public function testNestedDataIsWrittenToFeedback(): void
    {
        $items = $this->getNestedTestItems();
        $this->api->appendToFeedbackFile($items[0]);
        $this->api->appendToFile('feedback', $items[1]);

        $this->assertEquals($this->getExpectedFlattenedItems(), $this->api->getFeedbackWrittenContent());
    }

    public function testSeparator(): void
    {
        $items = $this->getNestedTestItems();
        $this->api->appendToFile('feedback', $items[0], '-');
        $this->api->appendToFile('feedback', $items[1], '-');

        $this->assertEquals($this->getExpectedFlattenedItems('-'), $this->api->getFeedbackWrittenContent());
    }

    public function testNestedDataIsCombinedInFeedback(): void
    {
        $items = $this->getNestedTestItems();
        unset($items[0]['id']);
        unset($items[1]['nested']);
        $this->api->appendToFeedbackFile($items[0]);
        $this->api->appendToFeedbackFile($items[1]);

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

    public function testNestedDataIsCombinedInOutput(): void
    {
        $items = $this->getNestedTestItems();
        unset($items[0]['id']);
        unset($items[1]['nested']);
        $this->api->appendToOutputFile($items[0]);
        $this->api->appendToOutputFile($items[1]);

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
