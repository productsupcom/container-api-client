<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class ReadInputFileStream extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    protected $type;
    protected $accept;
    /**
     * Will stream every item of the file in one response, framed as kind (1 byte) | length (uint32 big-endian) | payload. ITEM (0x01): one row as a MessagePack map, an array when the row keys are exactly 0..n-1. END (0x02): the item count as an unsigned 64-bit big-endian integer, the last frame of a complete stream. ERROR (0x03): a MessagePack {"message": ...} map, sent instead of END when the stream fails after the 200 response. Not available when the connector reads its input from a data store.
     * @param string $type
     * @param array{
     *    "show-hidden"?: bool, //Show (1) or hide (0) the columns whose names start with three underscores (___); hidden by default.
     *    "classification-id"?: int, //Classification ID for CSA export-delta
     * } $queryParameters
     * @param array $accept Accept content header application/octet-stream|application/json
     */
    public function __construct(string $type, array $queryParameters = [], array $accept = [])
    {
        $this->type = $type;
        $this->queryParameters = $queryParameters;
        $this->accept = $accept;
    }
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{type}'], [$this->type], '/input/{type}/stream');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => ['application/octet-stream', 'application/json']];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['show-hidden', 'classification-id']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('show-hidden', ['bool']);
        $optionsResolver->addAllowedTypes('classification-id', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamNotFoundException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (200 === $status) {
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamBadRequestException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse400', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamNotFoundException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse404', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamInternalServerErrorException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse500', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
