<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class StoreToInternalStorage extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput $requestBody
     */
    public function __construct(?\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput $requestBody = null)
    {
        $this->body = $requestBody;
    }
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/storage/internal';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput) {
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
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StoreToInternalStorageBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (202 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\StoreToInternalStorageBadRequestException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
