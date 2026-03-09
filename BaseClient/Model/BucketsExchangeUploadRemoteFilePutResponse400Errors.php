<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class BucketsExchangeUploadRemoteFilePutResponse400Errors extends \ArrayObject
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
     *
     *
     * @var string|null
     */
    protected $sourceFile;
    /**
     *
     *
     * @return string|null
     */
    public function getSourceFile(): ?string
    {
        return $this->sourceFile;
    }
    /**
     *
     *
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
}
