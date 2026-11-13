<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class WriteLog extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    protected $level;
    /**
     * @param string $level
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput $requestBody
     */
    public function __construct(string $level, ?\Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput $requestBody = null)
    {
        $this->level = $level;
        $this->body = $requestBody;
    }
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{level}'], [$this->level], '/logs/{level}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput) {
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
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogTooManyRequestsException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse201
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse201', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogBadRequestException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogTooManyRequestsException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse429', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
