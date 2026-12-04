<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\ContainerApi;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\BaseClient\Client as BaseClient;
use Productsup\CDE\ContainerApi\ContainerApi;
use Productsup\CDE\ContainerApi\Exception\UploadObjectFromExchangeFolderToBucketFailed;
use Productsup\CDE\ContainerApi\Exception\UploadToTransportFailed;

class UploadToTransportTest extends TestCase
{
    private ContainerApi $api;
    private MockHandler $handler;

    public function setUp(): void
    {
        $this->handler = new MockHandler();

        $client = new Client([
            'handler' => $this->handler,
        ]);

        $this->api = new ContainerApi(BaseClient::create($client));
    }

    public function testUploadSuccessfully(): void
    {
        $this->handler->append(
            new Response(202, $this->json(), json_encode([
                'message' => 'successful operation.',
                'data'    => [
                    'key'  => 'path-to-remote-file.txt',
                    'path' => 'https://transport.example/path-to-remote-file.txt',
                ],
            ])),
        );

        $response = $this->api->uploadToTransport('path-to-local-file.txt', 'path-to-remote-file.txt');
        $this->assertEquals('successful operation.', $response->getMessage());
        $this->assertEquals('path-to-remote-file.txt', $response->getData()->getKey());
        $this->assertEquals('https://transport.example/path-to-remote-file.txt', $response->getData()->getPath());
        $this->assertEquals('/upload/to-transport', $this->handler->getLastRequest()->getUri()->getPath());
        $contents = $this->handler->getLastRequest()->getBody()->getContents();
        $this->assertEquals('{"source_file":"path-to-local-file.txt","remote_file":"path-to-remote-file.txt"}', $contents);
    }

    public function testUploadWithOptionalArgumentsSendsThemInTheRequestBody(): void
    {
        $this->handler->append(
            new Response(202, $this->json(), json_encode([
                'message' => 'successful operation.',
                'data'    => [
                    'key'       => 'path-to-remote-file.csv',
                    'path'      => 'https://transport.example/path-to-remote-file.csv',
                    'unchanged' => false,
                ],
            ])),
        );

        $this->api->uploadToTransport('path-to-local-file.csv', 'path-to-remote-file.csv', 'text/csv', 30, true);

        $this->assertSame(
            [
                'source_file'       => 'path-to-local-file.csv',
                'remote_file'       => 'path-to-remote-file.csv',
                'content_type'      => 'text/csv',
                'expiry_days'       => 30,
                'skip_if_unchanged' => true,
            ],
            json_decode($this->handler->getLastRequest()->getBody()->getContents(), true),
        );
    }

    public function testUploadWithAFileLeftUnchangedReturnsItAsUnchanged(): void
    {
        $this->handler->append(
            new Response(202, $this->json(), json_encode([
                'message' => 'successful operation.',
                'data'    => [
                    'key'       => 'path-to-remote-file.csv',
                    'path'      => 'https://transport.example/path-to-remote-file.csv',
                    'unchanged' => true,
                ],
            ])),
        );

        $response = $this->api->uploadToTransport('path-to-local-file.csv', 'path-to-remote-file.csv', skipIfUnchanged: true);

        $this->assertTrue($response->getData()->getUnchanged());
    }

    public function testUploadWithAWrittenFileReturnsItAsNotUnchanged(): void
    {
        $this->handler->append(
            new Response(202, $this->json(), json_encode([
                'message' => 'successful operation.',
                'data'    => [
                    'key'       => 'path-to-remote-file.csv',
                    'path'      => 'https://transport.example/path-to-remote-file.csv',
                    'unchanged' => false,
                ],
            ])),
        );

        $response = $this->api->uploadToTransport('path-to-local-file.csv', 'path-to-remote-file.csv', skipIfUnchanged: true);

        $this->assertFalse($response->getData()->getUnchanged());
    }

    public function testCatchException(): void
    {
        $this->expectException(UploadToTransportFailed::class);

        $this->handler->append(
            new Response(500, $this->json(), '{}'),
        );

        $this->api->uploadToTransport('local-file', 'remote-file');
    }

    private function json(): array
    {
        return ['Content-Type' => 'application/json'];
    }
}
