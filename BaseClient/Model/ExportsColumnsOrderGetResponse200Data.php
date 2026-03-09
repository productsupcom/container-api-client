<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class ExportsColumnsOrderGetResponse200Data extends \ArrayObject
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
     * @var list<string>|null
     */
    protected $order;
    /**
     *
     *
     * @return list<string>|null
     */
    public function getOrder(): ?array
    {
        return $this->order;
    }
    /**
     *
     *
     * @param list<string>|null $order
     *
     * @return self
     */
    public function setOrder(?array $order): self
    {
        $this->initialized['order'] = true;
        $this->order = $order;
        return $this;
    }
}
