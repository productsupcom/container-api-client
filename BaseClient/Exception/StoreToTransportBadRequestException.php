<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class StoreToTransportBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400
     */
    private $storeToTransportPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400 $storeToTransportPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->storeToTransportPostResponse400 = $storeToTransportPostResponse400;
        $this->response = $response;
    }
    public function getStoreToTransportPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400
    {
        return $this->storeToTransportPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
