<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class WriteOutputFileStream extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    protected $type;
    /**
     * Will write every item of the request body to the file. The body is sent as application/octet-stream and framed as kind (1 byte) | length (uint32 big-endian) | payload. ITEM (0x01): one row as a MessagePack map, an array when the row keys are exactly 0..n-1. END (0x02): the item count as an unsigned 64-bit big-endian integer, the last frame. A body that does not end with a valid END frame writes nothing. Not available for output when the connector writes its output to a data store.
     * @param string $type
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     */
    public function __construct(string $type, $requestBody = null)
    {
        $this->type = $type;
        $this->body = $requestBody;
    }
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{type}'], [$this->type], '/output/{type}/stream');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if (is_string($this->body) or is_resource($this->body) or $this->body instanceof \Psr\Http\Message\StreamInterface) {
            return [['Content-Type' => ['application/octet-stream']], $this->body];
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
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamConflictException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamUnsupportedMediaTypeException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse201
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse201', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamBadRequestException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse400', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamConflictException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse409', 'json'), $response);
        }
        if (is_null($contentType) === false && (415 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamUnsupportedMediaTypeException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse415', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
