<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class CsaClassificationsList extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    /**
     *
     *
     * @param array $queryParameters {
     *     @var string $classification-path Name of CSA (classification) column
     * }
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/csa-classifications';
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
        $optionsResolver->setDefined(['classification-path']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('classification-path', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos($contentType, 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200', 'json');
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
