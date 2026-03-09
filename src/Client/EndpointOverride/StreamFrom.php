<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamFromInput;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchNotFoundException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException;
use Productsup\CDE\ContainerApi\Stream\MessagePackDataCodec;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\Serializer\SerializerInterface;

class StreamFrom extends StreamFromInput
{
    public function getBody(SerializerInterface $serializer, $streamFactory = null): array
    {
        return [['stream' => true, 'headers' => ['Accept' => 'application/x-msgpack']], null];
    }

    protected function transformResponseBody(ResponseInterface $response, SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();

        if (200 === $status && \str_contains($contentType, 'application/x-msgpack') !== false) {
            $stream = $response->getBody();

            if ($stream->getSize() === 0) {
                return null;
            }

            return MessagePackDataCodec::unpackStream($stream);
        }

        $body = (string)$response->getBody();
        if (404 === $status) {
            throw new ReadInputFileNextBatchNotFoundException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404', 'json'), $response);
        }

        throw new UnexpectedStatusCodeException($status, $body);
    }
}
