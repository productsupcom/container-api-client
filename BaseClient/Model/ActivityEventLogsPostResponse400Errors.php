<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class ActivityEventLogsPostResponse400Errors extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     *
     *
     * @var string|null
     */
    protected $additionalUserInfo;
    /**
     *
     *
     * @var string|null
     */
    protected $events;
    /**
     *
     *
     * @return string|null
     */
    public function getAdditionalUserInfo(): ?string
    {
        return $this->additionalUserInfo;
    }
    /**
     *
     *
     * @param string|null $additionalUserInfo
     *
     * @return self
     */
    public function setAdditionalUserInfo(?string $additionalUserInfo): self
    {
        $this->initialized['additionalUserInfo'] = true;
        $this->additionalUserInfo = $additionalUserInfo;
        return $this;
    }
    /**
     *
     *
     * @return string|null
     */
    public function getEvents(): ?string
    {
        return $this->events;
    }
    /**
     *
     *
     * @param string|null $events
     *
     * @return self
     */
    public function setEvents(?string $events): self
    {
        $this->initialized['events'] = true;
        $this->events = $events;
        return $this;
    }
}
