<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\MockContainerApi;

use Productsup\CDE\ContainerApi\MockContainerApi;
use PHPUnit\Framework\TestCase;

class MiscTest extends TestCase
{
    private MockContainerApi $api;

    public function setUp(): void
    {
        $this->api = new MockContainerApi();
    }

    public function testDefaultIsLive(): void
    {
        $this->assertTrue($this->api->isLive());
    }

    public function testStatusCanBeGiven(): void
    {
        $this->api->appendLiveStatus(false, true, false);
        $this->assertFalse($this->api->isLive());
        $this->assertTrue($this->api->isLive());
        $this->assertFalse($this->api->isLive());
    }

    public function testStatusDefineAfterForced(): void
    {
        $this->api->appendLiveStatus(false);
        $this->assertFalse($this->api->isLive());
        $this->assertTrue($this->api->isLive());
        $this->assertTrue($this->api->isLive());
    }
}
