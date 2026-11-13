<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\WriteOutputFileStream;
use Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse201;
use Productsup\CDE\ContainerApi\Exception\FileStreamRejected;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\Serializer\SerializerInterface;

final class StreamToFile extends WriteOutputFileStream
{
    /**
     * @throws FileStreamRejected
     */
    protected function transformResponseBody(
        ResponseInterface   $response,
        SerializerInterface $serializer,
        ?string             $contentType = null,
    ) {
        if ($response->getStatusCode() !== 201) {
            throw FileStreamRejected::fromResponse($response);
        }

        return new OutputTypeStreamPostResponse201();
    }
}
