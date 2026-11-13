<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamApiReadInputStreamOffsetsInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamOffsetsGetResponse500
     */
    private $streamApiInputStreamOffsetsGetResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamOffsetsGetResponse500 $streamApiInputStreamOffsetsGetResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->streamApiInputStreamOffsetsGetResponse500 = $streamApiInputStreamOffsetsGetResponse500;
        $this->response = $response;
    }
    public function getStreamApiInputStreamOffsetsGetResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamOffsetsGetResponse500
    {
        return $this->streamApiInputStreamOffsetsGetResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
