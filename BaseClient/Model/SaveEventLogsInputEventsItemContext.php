<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class SaveEventLogsInputEventsItemContext extends \ArrayObject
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
    protected $event0Key;
    /**
     *
     *
     * @return string|null
     */
    public function getEvent0Key(): ?string
    {
        return $this->event0Key;
    }
    /**
     *
     *
     * @param string|null $event0Key
     *
     * @return self
     */
    public function setEvent0Key(?string $event0Key): self
    {
        $this->initialized['event0Key'] = true;
        $this->event0Key = $event0Key;
        return $this;
    }
}
