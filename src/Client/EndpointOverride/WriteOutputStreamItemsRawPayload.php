<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiWriteCreateItemsToOutputStream;
use Psr\Http\Message\StreamInterface;
use Symfony\Component\Serializer\SerializerInterface;

class WriteOutputStreamItemsRawPayload extends StreamApiWriteCreateItemsToOutputStream
{
    private string $httpMethod;
    private StreamInterface $stream;

    public function __construct(string $httpMethod, StreamInterface $stream)
    {
        $this->httpMethod = $httpMethod;
        $this->stream = $stream;
    }

    public function getMethod(): string
    {
        return $this->httpMethod;
    }

    public function getBody(SerializerInterface $serializer, $streamFactory = null): array
    {
        return [
            [
                'Content-Type'      => ['application/x-ndjson'],
                'Transfer-Encoding' => ['chunked'],
            ],
            $this->stream,
        ];
    }
}
