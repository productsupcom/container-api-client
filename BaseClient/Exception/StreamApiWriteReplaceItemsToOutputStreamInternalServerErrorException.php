<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamApiWriteReplaceItemsToOutputStreamInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPutResponse500
     */
    private $streamApiOutputStreamItemsPutResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPutResponse500 $streamApiOutputStreamItemsPutResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->streamApiOutputStreamItemsPutResponse500 = $streamApiOutputStreamItemsPutResponse500;
        $this->response = $response;
    }
    public function getStreamApiOutputStreamItemsPutResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPutResponse500
    {
        return $this->streamApiOutputStreamItemsPutResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
