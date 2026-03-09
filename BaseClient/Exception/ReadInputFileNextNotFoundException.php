<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class ReadInputFileNextNotFoundException extends NotFoundException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse404
     */
    private $inputTypeNextGetResponse404;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse404 $inputTypeNextGetResponse404, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Not Found');
        $this->inputTypeNextGetResponse404 = $inputTypeNextGetResponse404;
        $this->response = $response;
    }
    public function getInputTypeNextGetResponse404(): \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse404
    {
        return $this->inputTypeNextGetResponse404;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
