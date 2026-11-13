<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamToOutputConflictException extends ConflictException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse409
     */
    private $streamOutputTypePostResponse409;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse409 $streamOutputTypePostResponse409, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Conflict');
        $this->streamOutputTypePostResponse409 = $streamOutputTypePostResponse409;
        $this->response = $response;
    }
    public function getStreamOutputTypePostResponse409(): \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse409
    {
        return $this->streamOutputTypePostResponse409;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
