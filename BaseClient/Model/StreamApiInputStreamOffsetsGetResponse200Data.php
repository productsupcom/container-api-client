<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class StreamApiInputStreamOffsetsGetResponse200Data extends \ArrayObject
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
     * @var StreamApiInputStreamOffsetsGetResponse200DataAttributes|null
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
     * @return StreamApiInputStreamOffsetsGetResponse200DataAttributes|null
     */
    public function getAttributes(): ?StreamApiInputStreamOffsetsGetResponse200DataAttributes
    {
        return $this->attributes;
    }
    /**
     * @param StreamApiInputStreamOffsetsGetResponse200DataAttributes|null $attributes
     *
     * @return self
     */
    public function setAttributes(?StreamApiInputStreamOffsetsGetResponse200DataAttributes $attributes): self
    {
        $this->initialized['attributes'] = true;
        $this->attributes = $attributes;
        return $this;
    }
}
