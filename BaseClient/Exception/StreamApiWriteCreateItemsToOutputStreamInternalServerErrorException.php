<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamApiWriteCreateItemsToOutputStreamInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPostResponse500
     */
    private $streamApiOutputStreamItemsPostResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPostResponse500 $streamApiOutputStreamItemsPostResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->streamApiOutputStreamItemsPostResponse500 = $streamApiOutputStreamItemsPostResponse500;
        $this->response = $response;
    }
    public function getStreamApiOutputStreamItemsPostResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPostResponse500
    {
        return $this->streamApiOutputStreamItemsPostResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
