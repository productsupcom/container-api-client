<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class BucketsExchangeDownloadRemoteFileGetResponse400Errors extends \ArrayObject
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
    protected $remoteFile;
    /**
     *
     *
     * @return string|null
     */
    public function getRemoteFile(): ?string
    {
        return $this->remoteFile;
    }
    /**
     *
     *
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
}
