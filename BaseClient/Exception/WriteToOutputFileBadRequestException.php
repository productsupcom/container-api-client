<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteToOutputFileBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400
     */
    private $outputTypePostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400 $outputTypePostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->outputTypePostResponse400 = $outputTypePostResponse400;
        $this->response = $response;
    }
    public function getOutputTypePostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400
    {
        return $this->outputTypePostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
