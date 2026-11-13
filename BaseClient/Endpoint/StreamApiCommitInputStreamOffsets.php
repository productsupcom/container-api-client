<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class StreamApiCommitInputStreamOffsets extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiCommitInputStreamOffsetsInput $requestBody
     */
    public function __construct(?\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiCommitInputStreamOffsetsInput $requestBody = null)
    {
        $this->body = $requestBody;
    }
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return '/stream-api/input-stream/offsets';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiCommitInputStreamOffsetsInput) {
            return [['Content-Type' => ['application/json']], $serializer->serialize($this->body, 'json')];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiCommitInputStreamOffsetsBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiCommitInputStreamOffsetsInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return null
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (200 === $status) {
            return null;
        }
        if (400 === $status) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiCommitInputStreamOffsetsBadRequestException($response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiCommitInputStreamOffsetsInternalServerErrorException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamOffsetsPatchResponse500', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
