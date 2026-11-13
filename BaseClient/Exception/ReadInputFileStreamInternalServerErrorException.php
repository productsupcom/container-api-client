<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class ReadInputFileStreamInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse500
     */
    private $inputTypeStreamGetResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse500 $inputTypeStreamGetResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->inputTypeStreamGetResponse500 = $inputTypeStreamGetResponse500;
        $this->response = $response;
    }
    public function getInputTypeStreamGetResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeStreamGetResponse500
    {
        return $this->inputTypeStreamGetResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
