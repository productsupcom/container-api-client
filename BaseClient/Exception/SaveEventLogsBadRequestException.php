<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class SaveEventLogsBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400
     */
    private $activityEventLogsPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400 $activityEventLogsPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->activityEventLogsPostResponse400 = $activityEventLogsPostResponse400;
        $this->response = $response;
    }
    public function getActivityEventLogsPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400
    {
        return $this->activityEventLogsPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
