<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class StreamApiInputStreamOffsetsGetResponse200DataAttributes extends \ArrayObject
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
     * @var list<StreamApiInputStreamOffsetsGetResponse200DataAttributesOffsetsItem>|null
     */
    protected $offsets;
    /**
     * @return list<StreamApiInputStreamOffsetsGetResponse200DataAttributesOffsetsItem>|null
     */
    public function getOffsets(): ?array
    {
        return $this->offsets;
    }
    /**
     * @param list<StreamApiInputStreamOffsetsGetResponse200DataAttributesOffsetsItem>|null $offsets
     *
     * @return self
     */
    public function setOffsets(?array $offsets): self
    {
        $this->initialized['offsets'] = true;
        $this->offsets = $offsets;
        return $this;
    }
}
