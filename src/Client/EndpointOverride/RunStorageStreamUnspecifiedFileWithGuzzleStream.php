<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\RunStorageStreamUnspecifiedFile;

class RunStorageStreamUnspecifiedFileWithGuzzleStream extends RunStorageStreamUnspecifiedFile
{
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        return [['stream' => 'true'], null];
    }

    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        return $response;
    }
}
