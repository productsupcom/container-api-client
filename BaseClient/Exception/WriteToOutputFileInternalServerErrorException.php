<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteToOutputFileInternalServerErrorException extends InternalServerErrorException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse500
     */
    private $outputTypePostResponse500;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse500 $outputTypePostResponse500, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Internal Server Error');
        $this->outputTypePostResponse500 = $outputTypePostResponse500;
        $this->response = $response;
    }
    public function getOutputTypePostResponse500(): \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse500
    {
        return $this->outputTypePostResponse500;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
