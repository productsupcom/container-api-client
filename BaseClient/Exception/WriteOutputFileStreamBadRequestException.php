<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteOutputFileStreamBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse400
     */
    private $outputTypeStreamPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse400 $outputTypeStreamPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->outputTypeStreamPostResponse400 = $outputTypeStreamPostResponse400;
        $this->response = $response;
    }
    public function getOutputTypeStreamPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse400
    {
        return $this->outputTypeStreamPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
