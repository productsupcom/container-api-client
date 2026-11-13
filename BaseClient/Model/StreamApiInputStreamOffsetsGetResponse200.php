<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class StreamApiInputStreamOffsetsGetResponse200 extends \ArrayObject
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
     * @var StreamApiInputStreamOffsetsGetResponse200Data|null
     */
    protected $data;
    /**
     * @return StreamApiInputStreamOffsetsGetResponse200Data|null
     */
    public function getData(): ?StreamApiInputStreamOffsetsGetResponse200Data
    {
        return $this->data;
    }
    /**
     * @param StreamApiInputStreamOffsetsGetResponse200Data|null $data
     *
     * @return self
     */
    public function setData(?StreamApiInputStreamOffsetsGetResponse200Data $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}
