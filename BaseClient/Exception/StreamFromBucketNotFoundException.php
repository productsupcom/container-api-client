<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StreamFromBucketNotFoundException extends NotFoundException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyGetResponse404
     */
    private $bucketsStreamKeyGetResponse404;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyGetResponse404 $bucketsStreamKeyGetResponse404, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Not Found');
        $this->bucketsStreamKeyGetResponse404 = $bucketsStreamKeyGetResponse404;
        $this->response = $response;
    }
    public function getBucketsStreamKeyGetResponse404(): \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyGetResponse404
    {
        return $this->bucketsStreamKeyGetResponse404;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
