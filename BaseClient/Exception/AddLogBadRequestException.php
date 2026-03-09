<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class AddLogBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400
     */
    private $activityLogsLevelPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400 $activityLogsLevelPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->activityLogsLevelPostResponse400 = $activityLogsLevelPostResponse400;
        $this->response = $response;
    }
    public function getActivityLogsLevelPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400
    {
        return $this->activityLogsLevelPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
