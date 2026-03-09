<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class ReadInputFileNextBatchNotFoundException extends NotFoundException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404
     */
    private $inputTypeNextBatchGetResponse404;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404 $inputTypeNextBatchGetResponse404, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Not Found');
        $this->inputTypeNextBatchGetResponse404 = $inputTypeNextBatchGetResponse404;
        $this->response = $response;
    }
    public function getInputTypeNextBatchGetResponse404(): \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404
    {
        return $this->inputTypeNextBatchGetResponse404;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
