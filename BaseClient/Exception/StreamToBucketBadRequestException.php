<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamToBucketBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyPutResponse400
     */
    private $bucketsStreamKeyPutResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyPutResponse400 $bucketsStreamKeyPutResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->bucketsStreamKeyPutResponse400 = $bucketsStreamKeyPutResponse400;
        $this->response = $response;
    }
    public function getBucketsStreamKeyPutResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyPutResponse400
    {
        return $this->bucketsStreamKeyPutResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
