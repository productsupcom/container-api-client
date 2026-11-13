<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class StreamApiCommitInputStreamOffsetsInput extends \ArrayObject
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
     * @var StreamApiCommitInputStreamOffsetsInputData|null
     */
    protected $data;
    /**
     * @return StreamApiCommitInputStreamOffsetsInputData|null
     */
    public function getData(): ?StreamApiCommitInputStreamOffsetsInputData
    {
        return $this->data;
    }
    /**
     * @param StreamApiCommitInputStreamOffsetsInputData|null $data
     *
     * @return self
     */
    public function setData(?StreamApiCommitInputStreamOffsetsInputData $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}
