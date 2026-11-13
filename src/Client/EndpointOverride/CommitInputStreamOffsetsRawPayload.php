<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\EndpointOverride;

use Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiCommitInputStreamOffsets;
use Symfony\Component\Serializer\SerializerInterface;

class CommitInputStreamOffsetsRawPayload extends StreamApiCommitInputStreamOffsets
{
    private string $jsonPayload;

    public function __construct(string $jsonPayload)
    {
        parent::__construct();
        $this->jsonPayload = $jsonPayload;
    }

    public function getBody(SerializerInterface $serializer, $streamFactory = null): array
    {
        return [['Content-Type' => ['application/json']], $this->jsonPayload];
    }
}
