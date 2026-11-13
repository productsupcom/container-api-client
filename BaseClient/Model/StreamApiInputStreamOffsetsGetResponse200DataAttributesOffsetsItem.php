<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class StreamApiInputStreamOffsetsGetResponse200DataAttributesOffsetsItem extends \ArrayObject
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
     * @var int|null
     */
    protected $partition;
    /**
     * @var int|null
     */
    protected $offset;
    /**
     * @return int|null
     */
    public function getPartition(): ?int
    {
        return $this->partition;
    }
    /**
     * @param int|null $partition
     *
     * @return self
     */
    public function setPartition(?int $partition): self
    {
        $this->initialized['partition'] = true;
        $this->partition = $partition;
        return $this;
    }
    /**
     * @return int|null
     */
    public function getOffset(): ?int
    {
        return $this->offset;
    }
    /**
     * @param int|null $offset
     *
     * @return self
     */
    public function setOffset(?int $offset): self
    {
        $this->initialized['offset'] = true;
        $this->offset = $offset;
        return $this;
    }
}
