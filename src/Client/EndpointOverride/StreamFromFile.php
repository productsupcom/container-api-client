<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\ReadInputFileStream;
use Productsup\CDE\ContainerApi\Exception\FileNotFoundException;
use Productsup\CDE\ContainerApi\Exception\FileStreamRejected;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Symfony\Component\Serializer\SerializerInterface;

final class StreamFromFile extends ReadInputFileStream
{
    /**
     * @throws FileNotFoundException
     * @throws FileStreamRejected
     */
    protected function transformResponseBody(
        ResponseInterface   $response,
        SerializerInterface $serializer,
        ?string             $contentType = null,
    ): StreamInterface {
        $status = $response->getStatusCode();
        if (self::isMissingFile($status, $contentType)) {
            throw new FileNotFoundException();
        }

        if ($status !== 200) {
            throw FileStreamRejected::fromResponse($response);
        }

        return $response->getBody();
    }

    private static function isMissingFile(int $status, ?string $contentType): bool
    {
        return $status === 404 && \str_contains(\strtolower($contentType ?? ''), 'application/json');
    }
}
