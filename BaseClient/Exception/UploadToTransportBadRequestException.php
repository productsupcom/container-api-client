<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class UploadToTransportBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400
     */
    private $uploadToTransportPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400 $uploadToTransportPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->uploadToTransportPostResponse400 = $uploadToTransportPostResponse400;
        $this->response = $response;
    }
    public function getUploadToTransportPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400
    {
        return $this->uploadToTransportPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
