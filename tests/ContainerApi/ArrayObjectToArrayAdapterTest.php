<?php

namespace Productsup\CDE\Tests\ContainerApi;

use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\ArrayObjectToArrayAdapter;

class ArrayObjectToArrayAdapterTest extends TestCase
{
    public function testSimpleArray(): void
    {
        $expected = [
            "first" => "one",
            "second" => [
                "one" => "is",
                "double" => "nested"
            ]
        ];

        $input = new \ArrayObject($expected);

        $adapter = new ArrayObjectToArrayAdapter();
        $this->assertEquals($expected, $adapter->toArray($input));
    }

    public function testNestedArray(): void
    {
        $expected = [
            "first" => "one",
            "second" => [
                "one" => "is",
                "double" => "nested"
            ]
        ];

        $input = new \ArrayObject([
            "first" => "one",
            "second" => new \ArrayObject([
                "one" => "is",
                "double" => "nested"
            ])
        ]);

        $adapter = new ArrayObjectToArrayAdapter();
        $this->assertEquals($expected, $adapter->toArray($input));
    }

    public function testArrayObjectInsideArray(): void
    {
        $expected = [
            "first" => "one",
            "second" => [
                "one" => "is",
                "double" => "nested"
            ]
        ];

        $input = [
            "first" => "one",
            "second" => new \ArrayObject([
                "one" => "is",
                "double" => "nested"
            ])
        ];

        $adapter = new ArrayObjectToArrayAdapter();
        $this->assertEquals($expected, $adapter->toArray($input));
    }
}
