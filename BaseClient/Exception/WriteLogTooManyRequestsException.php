<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteLogTooManyRequestsException extends TooManyRequestsException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse429
     */
    private $logsLevelPostResponse429;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse429 $logsLevelPostResponse429, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Too Many Requests');
        $this->logsLevelPostResponse429 = $logsLevelPostResponse429;
        $this->response = $response;
    }
    public function getLogsLevelPostResponse429(): \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse429
    {
        return $this->logsLevelPostResponse429;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
