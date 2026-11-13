<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamFromBucketBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyGetResponse400
     */
    private $bucketsStreamKeyGetResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyGetResponse400 $bucketsStreamKeyGetResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->bucketsStreamKeyGetResponse400 = $bucketsStreamKeyGetResponse400;
        $this->response = $response;
    }
    public function getBucketsStreamKeyGetResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyGetResponse400
    {
        return $this->bucketsStreamKeyGetResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
