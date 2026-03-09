<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteNestedToOutputDataStoreBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400
     */
    private $outputOutputNestedPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400 $outputOutputNestedPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->outputOutputNestedPostResponse400 = $outputOutputNestedPostResponse400;
        $this->response = $response;
    }
    public function getOutputOutputNestedPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400
    {
        return $this->outputOutputNestedPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
