<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamToOutputInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse500
     */
    private $streamOutputTypePostResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse500 $streamOutputTypePostResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->streamOutputTypePostResponse500 = $streamOutputTypePostResponse500;
        $this->response = $response;
    }
    public function getStreamOutputTypePostResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse500
    {
        return $this->streamOutputTypePostResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
