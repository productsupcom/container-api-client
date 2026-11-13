<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class StreamApiWriteDeleteItemsToOutputStream extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    /**
     * @param array{
     *    "all"?: string, //With "true", delete all items from the output stream instead of the items in the request body.
     * } $queryParameters
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    public function getMethod(): string
    {
        return 'DELETE';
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
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['all']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('all', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiWriteDeleteItemsToOutputStreamInternalServerErrorException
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
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiWriteDeleteItemsToOutputStreamInternalServerErrorException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsDeleteResponse500', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
