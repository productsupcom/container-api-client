<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\WriteToOutputFile;
use Symfony\Component\Serializer\SerializerInterface;

class WriteToOutputFileRawPayload extends WriteToOutputFile
{
    private string $jsonPayload;

    public function __construct(string $type, string $jsonPayload)
    {
        parent::__construct($type, null);
        $this->jsonPayload = $jsonPayload;
    }

    public function getBody(SerializerInterface $serializer, $streamFactory = null): array
    {
        return [['Content-Type' => ['application/json']], $this->jsonPayload];
    }
}
