<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class SaveAsyncFeedbackConfigBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400
     */
    private $asyncFeedbackConfigPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400 $asyncFeedbackConfigPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->asyncFeedbackConfigPostResponse400 = $asyncFeedbackConfigPostResponse400;
        $this->response = $response;
    }
    public function getAsyncFeedbackConfigPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400
    {
        return $this->asyncFeedbackConfigPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
