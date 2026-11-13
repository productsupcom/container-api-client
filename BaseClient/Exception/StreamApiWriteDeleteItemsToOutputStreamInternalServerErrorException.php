<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamApiWriteDeleteItemsToOutputStreamInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsDeleteResponse500
     */
    private $streamApiOutputStreamItemsDeleteResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsDeleteResponse500 $streamApiOutputStreamItemsDeleteResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->streamApiOutputStreamItemsDeleteResponse500 = $streamApiOutputStreamItemsDeleteResponse500;
        $this->response = $response;
    }
    public function getStreamApiOutputStreamItemsDeleteResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiOutputStreamItemsDeleteResponse500
    {
        return $this->streamApiOutputStreamItemsDeleteResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
