<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class StreamApiWriteUpdateItemsToOutputStream extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return '/stream-api/output-stream/items';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiWriteUpdateItemsToOutputStreamInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiWriteUpdateItemsToOutputStreamInternalServerErrorException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPatchResponse500', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
