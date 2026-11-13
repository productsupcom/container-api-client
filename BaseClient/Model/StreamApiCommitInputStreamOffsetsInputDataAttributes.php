<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class StreamApiCommitInputStreamOffsetsInputDataAttributes extends \ArrayObject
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
     * @var list<StreamApiCommitInputStreamOffsetsInputDataAttributesOffsetsItem>|null
     */
    protected $offsets;
    /**
     * @return list<StreamApiCommitInputStreamOffsetsInputDataAttributesOffsetsItem>|null
     */
    public function getOffsets(): ?array
    {
        return $this->offsets;
    }
    /**
     * @param list<StreamApiCommitInputStreamOffsetsInputDataAttributesOffsetsItem>|null $offsets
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
