<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteOutputFileStreamConflictException extends ConflictException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse409
     */
    private $outputTypeStreamPostResponse409;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse409 $outputTypeStreamPostResponse409, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Conflict');
        $this->outputTypeStreamPostResponse409 = $outputTypeStreamPostResponse409;
        $this->response = $response;
    }
    public function getOutputTypeStreamPostResponse409(): \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse409
    {
        return $this->outputTypeStreamPostResponse409;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
