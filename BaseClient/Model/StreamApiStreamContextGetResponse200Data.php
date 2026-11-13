<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class StreamApiStreamContextGetResponse200Data extends \ArrayObject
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
    protected $inputStreamId;
    /**
     * @var string|null
     */
    protected $outputStreamId;
    /**
     * @return string|null
     */
    public function getInputStreamId(): ?string
    {
        return $this->inputStreamId;
    }
    /**
     * @param string|null $inputStreamId
     *
     * @return self
     */
    public function setInputStreamId(?string $inputStreamId): self
    {
        $this->initialized['inputStreamId'] = true;
        $this->inputStreamId = $inputStreamId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getOutputStreamId(): ?string
    {
        return $this->outputStreamId;
    }
    /**
     * @param string|null $outputStreamId
     *
     * @return self
     */
    public function setOutputStreamId(?string $outputStreamId): self
    {
        $this->initialized['outputStreamId'] = true;
        $this->outputStreamId = $outputStreamId;
        return $this;
    }
}
