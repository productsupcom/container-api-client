<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class UploadToTransportInput extends \ArrayObject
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
    protected $sourceFile;
    /**
     * @var string|null
     */
    protected $remoteFile;
    /**
     * @var string|null
     */
    protected $contentType;
    /**
     * @var int|null
     */
    protected $expiryDays;
    /**
     * @var bool|null
     */
    protected $skipIfUnchanged;
    /**
     * @return string|null
     */
    public function getSourceFile(): ?string
    {
        return $this->sourceFile;
    }
    /**
     * @param string|null $sourceFile
     *
     * @return self
     */
    public function setSourceFile(?string $sourceFile): self
    {
        $this->initialized['sourceFile'] = true;
        $this->sourceFile = $sourceFile;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getRemoteFile(): ?string
    {
        return $this->remoteFile;
    }
    /**
     * @param string|null $remoteFile
     *
     * @return self
     */
    public function setRemoteFile(?string $remoteFile): self
    {
        $this->initialized['remoteFile'] = true;
        $this->remoteFile = $remoteFile;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getContentType(): ?string
    {
        return $this->contentType;
    }
    /**
     * @param string|null $contentType
     *
     * @return self
     */
    public function setContentType(?string $contentType): self
    {
        $this->initialized['contentType'] = true;
        $this->contentType = $contentType;
        return $this;
    }
    /**
     * @return int|null
     */
    public function getExpiryDays(): ?int
    {
        return $this->expiryDays;
    }
    /**
     * @param int|null $expiryDays
     *
     * @return self
     */
    public function setExpiryDays(?int $expiryDays): self
    {
        $this->initialized['expiryDays'] = true;
        $this->expiryDays = $expiryDays;
        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSkipIfUnchanged(): ?bool
    {
        return $this->skipIfUnchanged;
    }
    /**
     * @param bool|null $skipIfUnchanged
     *
     * @return self
     */
    public function setSkipIfUnchanged(?bool $skipIfUnchanged): self
    {
        $this->initialized['skipIfUnchanged'] = true;
        $this->skipIfUnchanged = $skipIfUnchanged;
        return $this;
    }
}
