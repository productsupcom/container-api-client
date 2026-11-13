<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use MessagePack\MessagePack;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\FileNotFoundException;
use Productsup\CDE\ContainerApi\Exception\FileStreamFailed;
use Productsup\CDE\ContainerApi\Exception\FileStreamRejected;
use Productsup\CDE\ContainerApi\Exception\FileStreamTruncated;
use Productsup\CDE\ContainerApi\Stream\ItemStreamCodec;

final class StreamFromFileTest extends TestCase
{
    public function testStreamFromFileWithQueryParametersSendsThemToTheFileStreamRoute(): void
    {
        $handler = new MockHandler([
            new Response(200, ['Content-Type' => 'application/octet-stream'], ItemStreamCodec::packEnd(0)),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        \iterator_to_array($containerApi->streamFromFile('input', ['show-hidden' => true]));

        $request = $handler->getLastRequest();
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/input/input/stream', $request->getUri()->getPath());
        self::assertSame('show-hidden=1', $request->getUri()->getQuery());
    }

    public function testStreamFromFileWithItemFramesYieldsTheRows(): void
    {
        $handler = new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/octet-stream'],
                ItemStreamCodec::packItem(['id' => 1, 'name' => 'Item 1'])
                . ItemStreamCodec::packItem(['id' => 2, 'name' => 'Item 2'])
                . ItemStreamCodec::packEnd(2),
            ),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        self::assertSame(
            [['id' => 1, 'name' => 'Item 1'], ['id' => 2, 'name' => 'Item 2']],
            \iterator_to_array($containerApi->streamFromFile('input')),
        );
    }

    public function testStreamFromFileWithMissingFileThrowsFileNotFound(): void
    {
        self::expectException(FileNotFoundException::class);

        $handler = new MockHandler([
            new Response(404, ['Content-Type' => 'application/json'], '{"message": "Requested file not provided."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        \iterator_to_array($containerApi->streamFromFile('input'));
    }

    public function testStreamFromFileWithNonJsonNotFoundThrowsFileStreamRejected(): void
    {
        self::expectException(FileStreamRejected::class);
        self::expectExceptionMessage('The container API rejected the file stream.');
        self::expectExceptionCode(404);

        $handler = new MockHandler([
            new Response(404, ['Content-Type' => 'text/html'], '<html><body>Not Found</body></html>'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        \iterator_to_array($containerApi->streamFromFile('input'));
    }

    public function testStreamFromFileWithBadRequestThrowsFileStreamRejected(): void
    {
        self::expectException(FileStreamRejected::class);
        self::expectExceptionMessage('The container API rejected the file stream.');
        self::expectExceptionCode(400);

        $handler = new MockHandler([
            new Response(400, ['Content-Type' => 'application/json'], '{"message": "Bad request."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        \iterator_to_array($containerApi->streamFromFile('input'));
    }

    public function testStreamFromFileWithNonJsonServerErrorThrowsFileStreamRejected(): void
    {
        self::expectException(FileStreamRejected::class);
        self::expectExceptionMessage('The container API rejected the file stream.');
        self::expectExceptionCode(500);

        $handler = new MockHandler([
            new Response(500, ['Content-Type' => 'text/plain'], 'Internal Server Error'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        \iterator_to_array($containerApi->streamFromFile('input'));
    }

    public function testStreamFromFileWithConnectionFailureThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream transfer failed.');

        $handler = new MockHandler([
            new ConnectException('Connection refused.', new Request('GET', '/input/input/stream')),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        \iterator_to_array($containerApi->streamFromFile('input'));
    }

    public function testStreamFromFileWithFailingBodyReadThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream transfer failed.');

        $itemStream = new FnStream([
            'read' => static fn (int $length): string => throw new \RuntimeException('Unable to read from stream.'),
            'eof' => static fn (): bool => false,
        ]);
        $handler = new MockHandler([
            new Response(200, ['Content-Type' => 'application/octet-stream'], $itemStream),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        \iterator_to_array($containerApi->streamFromFile('input'));
    }

    public function testStreamFromFileWithErrorFrameThrowsFileStreamFailed(): void
    {
        self::expectException(FileStreamFailed::class);
        self::expectExceptionMessage('The file stream failed on the container API.');

        $handler = new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/octet-stream'],
                ItemStreamCodec::packItem(['id' => 1])
                . \hex2bin('03' . '0000001f') . MessagePack::pack(['message' => 'Reading items failed.']),
            ),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));

        \iterator_to_array($containerApi->streamFromFile('input'));
    }
}
