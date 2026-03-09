<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamToOutput;
use Psr\Http\Message\StreamInterface;
use Symfony\Component\Serializer\SerializerInterface;

class StreamTo extends StreamToOutput
{
    private StreamInterface $stream;

    public function __construct(string $type, StreamInterface $stream)
    {
        parent::__construct($type);
        $this->stream = $stream;
    }

    public function getBody(SerializerInterface $serializer, $streamFactory = null): array
    {
        return [
            [
                'Content-Type'      => ['application/x-msgpack'],
                'Transfer-Encoding' => ['chunked'],
            ],
            $this->stream,
        ];
    }
}
