<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class ListOnTransportBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400
     */
    private $listOnTransportGetResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400 $listOnTransportGetResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->listOnTransportGetResponse400 = $listOnTransportGetResponse400;
        $this->response = $response;
    }
    public function getListOnTransportGetResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400
    {
        return $this->listOnTransportGetResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
