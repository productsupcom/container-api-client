<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class WriteLogBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400
     */
    private $logsLevelPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400 $logsLevelPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->logsLevelPostResponse400 = $logsLevelPostResponse400;
        $this->response = $response;
    }
    public function getLogsLevelPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400
    {
        return $this->logsLevelPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
