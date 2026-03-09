<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class SaveEventLogsInputEventsItem extends \ArrayObject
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
     * @var int|null
     */
    protected $id;
    /**
     *
     *
     * @var SaveEventLogsInputEventsItemContext|null
     */
    protected $context;
    /**
     *
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }
    /**
     *
     *
     * @param int|null $id
     *
     * @return self
     */
    public function setId(?int $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     *
     *
     * @return SaveEventLogsInputEventsItemContext|null
     */
    public function getContext(): ?SaveEventLogsInputEventsItemContext
    {
        return $this->context;
    }
    /**
     *
     *
     * @param SaveEventLogsInputEventsItemContext|null $context
     *
     * @return self
     */
    public function setContext(?SaveEventLogsInputEventsItemContext $context): self
    {
        $this->initialized['context'] = true;
        $this->context = $context;
        return $this;
    }
}
