<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class AddNotificationTooManyRequestsException extends TooManyRequestsException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse429
     */
    private $activityNotificationsLevelPostResponse429;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse429 $activityNotificationsLevelPostResponse429, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Too Many Requests');
        $this->activityNotificationsLevelPostResponse429 = $activityNotificationsLevelPostResponse429;
        $this->response = $response;
    }
    public function getActivityNotificationsLevelPostResponse429(): \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse429
    {
        return $this->activityNotificationsLevelPostResponse429;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
