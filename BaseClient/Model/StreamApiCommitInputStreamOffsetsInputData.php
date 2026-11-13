<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class StreamApiCommitInputStreamOffsetsInputData extends \ArrayObject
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
     * @var string|null
     */
    protected $type;
    /**
     * @var StreamApiCommitInputStreamOffsetsInputDataAttributes|null
     */
    protected $attributes;
    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
     * @param string|null $type
     *
     * @return self
     */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * @return StreamApiCommitInputStreamOffsetsInputDataAttributes|null
     */
    public function getAttributes(): ?StreamApiCommitInputStreamOffsetsInputDataAttributes
    {
        return $this->attributes;
    }
    /**
     * @param StreamApiCommitInputStreamOffsetsInputDataAttributes|null $attributes
     *
     * @return self
     */
    public function setAttributes(?StreamApiCommitInputStreamOffsetsInputDataAttributes $attributes): self
    {
        $this->initialized['attributes'] = true;
        $this->attributes = $attributes;
        return $this;
    }
}
