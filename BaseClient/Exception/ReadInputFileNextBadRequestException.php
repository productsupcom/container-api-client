<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class ReadInputFileNextBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400
     */
    private $inputTypeNextGetResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400 $inputTypeNextGetResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->inputTypeNextGetResponse400 = $inputTypeNextGetResponse400;
        $this->response = $response;
    }
    public function getInputTypeNextGetResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400
    {
        return $this->inputTypeNextGetResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
