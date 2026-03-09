<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class AddNotificationBadRequestException extends BadRequestException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400
     */
    private $activityNotificationsLevelPostResponse400;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400 $activityNotificationsLevelPostResponse400, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Bad Request');
        $this->activityNotificationsLevelPostResponse400 = $activityNotificationsLevelPostResponse400;
        $this->response = $response;
    }
    public function getActivityNotificationsLevelPostResponse400(): \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400
    {
        return $this->activityNotificationsLevelPostResponse400;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
