<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamApiReadInputStreamItemsInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamItemsGetResponse500
     */
    private $streamApiInputStreamItemsGetResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamItemsGetResponse500 $streamApiInputStreamItemsGetResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->streamApiInputStreamItemsGetResponse500 = $streamApiInputStreamItemsGetResponse500;
        $this->response = $response;
    }
    public function getStreamApiInputStreamItemsGetResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamItemsGetResponse500
    {
        return $this->streamApiInputStreamItemsGetResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
