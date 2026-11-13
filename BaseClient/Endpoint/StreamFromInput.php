<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class StreamFromInput extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    protected $type;
    /**
     * Deprecated for file input: use GET /input/{type}/stream, which streams every item in one response. Data-store input keeps this route until its item stream exists. Will stream items from the input, if no more: empty response. WARNING: Type "full" is deprecated. Use "input" instead.
     * @param string $type
     * @param array{
     *    "size"?: int, //Size of the batch, from 1 to 1000; 1000 by default.
     *    "show-hidden"?: bool, //Show (1) or hide (0) the system columns, whose names start with three underscores (___) in input files and contain them in data stores; hidden by default.
     *    "classification-id"?: int, //Classification ID for CSA export-delta
     * } $queryParameters
     */
    public function __construct(string $type, array $queryParameters = [])
    {
        $this->type = $type;
        $this->queryParameters = $queryParameters;
    }
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{type}'], [$this->type], '/stream/input/{type}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        return [[], null];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['size', 'show-hidden', 'classification-id']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('size', ['int']);
        $optionsResolver->addAllowedTypes('show-hidden', ['bool']);
        $optionsResolver->addAllowedTypes('classification-id', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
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
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
