<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamApiCommitInputStreamOffsetsInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamOffsetsPatchResponse500
     */
    private $streamApiInputStreamOffsetsPatchResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamOffsetsPatchResponse500 $streamApiInputStreamOffsetsPatchResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->streamApiInputStreamOffsetsPatchResponse500 = $streamApiInputStreamOffsetsPatchResponse500;
        $this->response = $response;
    }
    public function getStreamApiInputStreamOffsetsPatchResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamOffsetsPatchResponse500
    {
        return $this->streamApiInputStreamOffsetsPatchResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
