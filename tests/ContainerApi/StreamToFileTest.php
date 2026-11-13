<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use MessagePack\Exception\PackingFailedException;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\FileStreamRejected;
use Productsup\CDE\ContainerApi\Exception\FileStreamTruncated;
use Productsup\CDE\ContainerApi\Stream\ItemStreamCodec;
use Psr\Http\Message\RequestInterface;

final class StreamToFileTest extends TestCase
{
    public function testStreamToFileWithTwoRowsPostsTheFramedRows(): void
    {
        $handler = new MockHandler([
            new Response(201, ['Content-Type' => 'application/json'], '{"message": "Written successfully."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));
        $items = (static function (): \Generator {
            yield ['id' => 1, 'name' => 'Item 1'];
            yield ['id' => 2, 'name' => 'Item 2'];
        })();

        $containerApi->streamToFile('output', $items);

        $request = $handler->getLastRequest();
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/output/output/stream', $request->getUri()->getPath());
        self::assertSame('application/octet-stream', $request->getHeaderLine('Content-Type'));
        self::assertSame(
            ItemStreamCodec::packItem(['id' => 1, 'name' => 'Item 1'])
            . ItemStreamCodec::packItem(['id' => 2, 'name' => 'Item 2'])
            . ItemStreamCodec::packEnd(2),
            (string) $request->getBody(),
        );
    }

    public function testStreamToFileWithEmptyGeneratorSendsNoRequest(): void
    {
        $handler = new MockHandler();
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));
        $items = (static function (): \Generator {
            yield from [];
        })();

        $containerApi->streamToFile('output', $items);

        self::assertNull($handler->getLastRequest());
    }

    public function testStreamToFileWithAdvancedGeneratorPostsTheRemainingRows(): void
    {
        $handler = new MockHandler([
            new Response(201, ['Content-Type' => 'application/json'], '{"message": "Written successfully."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));
        $items = (static function (): \Generator {
            yield ['id' => 1, 'name' => 'Item 1'];
            yield ['id' => 2, 'name' => 'Item 2'];
            yield ['id' => 3, 'name' => 'Item 3'];
        })();
        $items->next();

        $containerApi->streamToFile('output', $items);

        self::assertSame(
            ItemStreamCodec::packItem(['id' => 2, 'name' => 'Item 2'])
            . ItemStreamCodec::packItem(['id' => 3, 'name' => 'Item 3'])
            . ItemStreamCodec::packEnd(2),
            (string) $handler->getLastRequest()->getBody(),
        );
    }

    public function testStreamToFileWithPlainTextCreatedResponseSucceeds(): void
    {
        self::expectNotToPerformAssertions();

        $handler = new MockHandler([
            new Response(201, ['Content-Type' => 'text/plain'], 'Written successfully.'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));
        $items = (static function (): \Generator {
            yield ['id' => 1, 'name' => 'Item 1'];
        })();

        $containerApi->streamToFile('output', $items);
    }

    public function testStreamToFileWithMaximumFileSizeReachedThrowsFileStreamRejected(): void
    {
        self::expectException(FileStreamRejected::class);
        self::expectExceptionMessage('The container API rejected the file stream.');
        self::expectExceptionCode(409);

        $handler = new MockHandler([
            new Response(409, ['Content-Type' => 'application/json'], '{"message": "File size reached maximum."}'),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));
        $items = (static function (): \Generator {
            yield ['id' => 1, 'name' => 'Item 1'];
        })();

        $containerApi->streamToFile('output', $items);
    }

    public function testStreamToFileWithConnectionFailureThrowsFileStreamTruncated(): void
    {
        self::expectException(FileStreamTruncated::class);
        self::expectExceptionMessage('The file stream transfer failed.');

        $handler = new MockHandler([
            new ConnectException('Connection refused.', new Request('POST', '/output/output/stream')),
        ]);
        $containerApi = new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));
        $items = (static function (): \Generator {
            yield ['id' => 1, 'name' => 'Item 1'];
        })();

        $containerApi->streamToFile('output', $items);
    }

    public function testStreamToFileWithGeneratorThrowingConnectExceptionRethrowsIt(): void
    {
        self::expectException(ConnectException::class);
        self::expectExceptionMessage('Enrichment service unreachable.');

        $containerApi = $this->containerApiUploadingTheBody();
        $items = (static function (): \Generator {
            yield ['id' => 1, 'name' => 'Item 1'];

            throw new ConnectException('Enrichment service unreachable.', new Request('GET', '/enrichment'));
        })();

        $containerApi->streamToFile('output', $items);
    }

    public function testStreamToFileWithGeneratorThrowingDomainExceptionRethrowsIt(): void
    {
        self::expectException(\DomainException::class);
        self::expectExceptionMessage('Row enrichment failed.');

        $containerApi = $this->containerApiUploadingTheBody();
        $items = (static function (): \Generator {
            yield ['id' => 1, 'name' => 'Item 1'];

            throw new \DomainException('Row enrichment failed.');
        })();

        $containerApi->streamToFile('output', $items);
    }

    public function testStreamToFileWithUnpackableRowRethrowsPackingFailed(): void
    {
        self::expectException(PackingFailedException::class);

        $containerApi = $this->containerApiUploadingTheBody();
        $items = (static function (): \Generator {
            yield ['id' => new \stdClass()];
        })();

        $containerApi->streamToFile('output', $items);
    }

    private function containerApiUploadingTheBody(): ContainerApi
    {
        $handler = static function (RequestInterface $request): PromiseInterface {
            (string) $request->getBody();

            return Create::promiseFor(
                new Response(201, ['Content-Type' => 'application/json'], '{"message": "Written successfully."}'),
            );
        };

        return new ContainerApi(BaseClient::create(new Client(['handler' => $handler])));
    }
}
