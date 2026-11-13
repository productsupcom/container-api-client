<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class AddLogTooManyRequestsException extends TooManyRequestsException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse429
     */
    private $activityLogsLevelPostResponse429;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse429 $activityLogsLevelPostResponse429, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Too Many Requests');
        $this->activityLogsLevelPostResponse429 = $activityLogsLevelPostResponse429;
        $this->response = $response;
    }
    public function getActivityLogsLevelPostResponse429(): \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse429
    {
        return $this->activityLogsLevelPostResponse429;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
