<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\Stream;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\Stream\GuzzleLazyFileStream;

final class GuzzleLazyFileStreamTest extends TestCase
{
    public function testMiddlewareWithFileStreamReadMarksItLazy(): void
    {
        $handler = new MockHandler([new Response(200)]);
        $stack = new HandlerStack($handler);
        $stack->push(GuzzleLazyFileStream::middleware());

        $stack(
            new Request('GET', '/input/input/stream', ['Accept' => ['application/octet-stream', 'application/json']]),
            ['read_timeout' => 60],
        )->wait();

        self::assertSame(['read_timeout' => 60, 'stream' => true], $handler->getLastOptions());
    }

    public function testMiddlewareWithBucketDownloadLeavesTheOptionsUnchanged(): void
    {
        $handler = new MockHandler([new Response(200)]);
        $stack = new HandlerStack($handler);
        $stack->push(GuzzleLazyFileStream::middleware());

        $stack(
            new Request(
                'GET',
                '/buckets/stream/feed.csv',
                ['Accept' => ['application/octet-stream', 'application/json']],
            ),
            ['read_timeout' => 60],
        )->wait();

        self::assertSame(['read_timeout' => 60], $handler->getLastOptions());
    }

    public function testMiddlewareWithRunStorageDownloadLeavesTheOptionsUnchanged(): void
    {
        $handler = new MockHandler([new Response(200)]);
        $stack = new HandlerStack($handler);
        $stack->push(GuzzleLazyFileStream::middleware());

        $stack(
            new Request('GET', '/run-storage/unspecified/feed.csv', ['Accept' => 'application/octet-stream']),
            ['read_timeout' => 60],
        )->wait();

        self::assertSame(['read_timeout' => 60], $handler->getLastOptions());
    }

    public function testMiddlewareWithFileStreamWriteLeavesTheOptionsUnchanged(): void
    {
        $handler = new MockHandler([new Response(201)]);
        $stack = new HandlerStack($handler);
        $stack->push(GuzzleLazyFileStream::middleware());

        $stack(
            new Request(
                'POST',
                '/output/output/stream',
                ['Accept' => 'application/json', 'Content-Type' => 'application/octet-stream'],
            ),
            ['read_timeout' => 60],
        )->wait();

        self::assertSame(['read_timeout' => 60], $handler->getLastOptions());
    }
}
