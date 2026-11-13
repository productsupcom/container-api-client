<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteToOutputFileConflictException extends ConflictException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse409
     */
    private $outputTypePostResponse409;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse409 $outputTypePostResponse409, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Conflict');
        $this->outputTypePostResponse409 = $outputTypePostResponse409;
        $this->response = $response;
    }
    public function getOutputTypePostResponse409(): \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse409
    {
        return $this->outputTypePostResponse409;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
