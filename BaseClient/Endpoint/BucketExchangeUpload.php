<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Endpoint;

class BucketExchangeUpload extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\BaseEndpoint implements \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Endpoint
{
    use \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\EndpointTrait;
    protected $remoteFile;
    /**
     * This endpoint is now deprecated and should no longer be used. Please use PUT /buckets/stream/{key} instead.
     * @param string $remoteFile
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput $requestBody
     */
    public function __construct(string $remoteFile, ?\Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput $requestBody = null)
    {
        $this->remoteFile = $remoteFile;
        $this->body = $requestBody;
    }
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{remoteFile}'], [$this->remoteFile], '/buckets/exchange/upload/{remoteFile}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput) {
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
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\BucketExchangeUploadBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse202
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (202 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse202', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\BucketExchangeUploadBadRequestException($serializer->deserialize($body, 'Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400', 'json'), $response);
        }
        throw new \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException($status, $body);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}
