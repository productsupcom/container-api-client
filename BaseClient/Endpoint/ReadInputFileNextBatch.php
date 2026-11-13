<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class ReadInputFileNextBatch extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    protected $type;
    /**
     * Will return the next batch of items from the file, if no more: empty response. WARNING: Type "full" is deprecated. Use "input" instead.
     * @param string $type
     * @param array{
     *    "size"?: int, //Size of the batch (should be 0 < size < 1000), default 1
     *    "show-hidden"?: bool, //Show or hide columns with double underscore in name. Hidden by default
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
        return str_replace(['{type}'], [$this->type], '/input/{type}/next_batch');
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
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchNotFoundException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchBadRequestException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchNotFoundException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchInternalServerErrorException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse500', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
