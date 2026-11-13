<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamToOutputBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse400
     */
    private $streamOutputTypePostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse400 $streamOutputTypePostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->streamOutputTypePostResponse400 = $streamOutputTypePostResponse400;
        $this->response = $response;
    }
    public function getStreamOutputTypePostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse400
    {
        return $this->streamOutputTypePostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
