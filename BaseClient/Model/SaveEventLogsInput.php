<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class SaveEventLogsInput extends \ArrayObject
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
     * @var SaveEventLogsInputAdditionalUserInfo|null
     */
    protected $additionalUserInfo;
    /**
     *
     *
     * @var list<SaveEventLogsInputEventsItem>|null
     */
    protected $events;
    /**
     *
     *
     * @return SaveEventLogsInputAdditionalUserInfo|null
     */
    public function getAdditionalUserInfo(): ?SaveEventLogsInputAdditionalUserInfo
    {
        return $this->additionalUserInfo;
    }
    /**
     *
     *
     * @param SaveEventLogsInputAdditionalUserInfo|null $additionalUserInfo
     *
     * @return self
     */
    public function setAdditionalUserInfo(?SaveEventLogsInputAdditionalUserInfo $additionalUserInfo): self
    {
        $this->initialized['additionalUserInfo'] = true;
        $this->additionalUserInfo = $additionalUserInfo;
        return $this;
    }
    /**
     *
     *
     * @return list<SaveEventLogsInputEventsItem>|null
     */
    public function getEvents(): ?array
    {
        return $this->events;
    }
    /**
     *
     *
     * @param list<SaveEventLogsInputEventsItem>|null $events
     *
     * @return self
     */
    public function setEvents(?array $events): self
    {
        $this->initialized['events'] = true;
        $this->events = $events;
        return $this;
    }
}
