<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class InputTypeNextBatchGetResponse400Errors extends \ArrayObject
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
    protected $size;
    /**
     *
     *
     * @return string|null
     */
    public function getSize(): ?string
    {
        return $this->size;
    }
    /**
     *
     *
     * @param string|null $size
     *
     * @return self
     */
    public function setSize(?string $size): self
    {
        $this->initialized['size'] = true;
        $this->size = $size;
        return $this;
    }
}
