<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class BucketDeleteFileBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400
     */
    private $bucketsDeleteRemoteFileDeleteResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400 $bucketsDeleteRemoteFileDeleteResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->bucketsDeleteRemoteFileDeleteResponse400 = $bucketsDeleteRemoteFileDeleteResponse400;
        $this->response = $response;
    }
    public function getBucketsDeleteRemoteFileDeleteResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400
    {
        return $this->bucketsDeleteRemoteFileDeleteResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
