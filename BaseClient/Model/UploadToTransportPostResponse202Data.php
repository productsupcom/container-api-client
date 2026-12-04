<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class UploadToTransportPostResponse202Data extends \ArrayObject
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
    protected $key;
    /**
     * @var string|null
     */
    protected $path;
    /**
     * @var bool|null
     */
    protected $unchanged;
    /**
     * @return string|null
     */
    public function getKey(): ?string
    {
        return $this->key;
    }
    /**
     * @param string|null $key
     *
     * @return self
     */
    public function setKey(?string $key): self
    {
        $this->initialized['key'] = true;
        $this->key = $key;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPath(): ?string
    {
        return $this->path;
    }
    /**
     * @param string|null $path
     *
     * @return self
     */
    public function setPath(?string $path): self
    {
        $this->initialized['path'] = true;
        $this->path = $path;
        return $this;
    }
    /**
     * @return bool|null
     */
    public function getUnchanged(): ?bool
    {
        return $this->unchanged;
    }
    /**
     * @param bool|null $unchanged
     *
     * @return self
     */
    public function setUnchanged(?bool $unchanged): self
    {
        $this->initialized['unchanged'] = true;
        $this->unchanged = $unchanged;
        return $this;
    }
}
