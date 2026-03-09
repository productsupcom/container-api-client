<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\WriteToOutputFile;
use Symfony\Component\Serializer\SerializerInterface;

class StreamToOutputFile extends WriteToOutputFile
{
    private string $packedPayload;

    public function __construct(string $type, string $packedPayload)
    {
        parent::__construct($type, null);
        $this->packedPayload = $packedPayload;
    }

    public function getBody(SerializerInterface $serializer, $streamFactory = null): array
    {
        return [
            [
                'Content-Type'     => ['application/x-msgpack'],
            ],
            $this->packedPayload,
        ];
    }
}
