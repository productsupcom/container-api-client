<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class ReadInputFileStreamBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse400
     */
    private $inputTypeStreamGetResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse400 $inputTypeStreamGetResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->inputTypeStreamGetResponse400 = $inputTypeStreamGetResponse400;
        $this->response = $response;
    }
    public function getInputTypeStreamGetResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse400
    {
        return $this->inputTypeStreamGetResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
