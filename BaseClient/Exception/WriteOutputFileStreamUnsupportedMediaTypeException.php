<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteOutputFileStreamUnsupportedMediaTypeException extends UnsupportedMediaTypeException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse415
     */
    private $outputTypeStreamPostResponse415;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse415 $outputTypeStreamPostResponse415, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Unsupported Media Type');
        $this->outputTypeStreamPostResponse415 = $outputTypeStreamPostResponse415;
        $this->response = $response;
    }
    public function getOutputTypeStreamPostResponse415(): \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse415
    {
        return $this->outputTypeStreamPostResponse415;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
