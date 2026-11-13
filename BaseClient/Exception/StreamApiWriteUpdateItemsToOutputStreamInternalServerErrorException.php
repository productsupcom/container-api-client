<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamApiWriteUpdateItemsToOutputStreamInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPatchResponse500
     */
    private $streamApiOutputStreamItemsPatchResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPatchResponse500 $streamApiOutputStreamItemsPatchResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->streamApiOutputStreamItemsPatchResponse500 = $streamApiOutputStreamItemsPatchResponse500;
        $this->response = $response;
    }
    public function getStreamApiOutputStreamItemsPatchResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsPatchResponse500
    {
        return $this->streamApiOutputStreamItemsPatchResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
