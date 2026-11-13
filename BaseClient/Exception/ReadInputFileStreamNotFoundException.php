<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class ReadInputFileStreamNotFoundException extends NotFoundException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse404
     */
    private $inputTypeStreamGetResponse404;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse404 $inputTypeStreamGetResponse404, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Not Found');
        $this->inputTypeStreamGetResponse404 = $inputTypeStreamGetResponse404;
        $this->response = $response;
    }
    public function getInputTypeStreamGetResponse404(): \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse404
    {
        return $this->inputTypeStreamGetResponse404;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
