<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class ListOnTransportGetResponse400Errors extends \ArrayObject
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
    protected $siteChannelId;
    /**
     *
     *
     * @return string|null
     */
    public function getSiteChannelId(): ?string
    {
        return $this->siteChannelId;
    }
    /**
     *
     *
     * @param string|null $siteChannelId
     *
     * @return self
     */
    public function setSiteChannelId(?string $siteChannelId): self
    {
        $this->initialized['siteChannelId'] = true;
        $this->siteChannelId = $siteChannelId;
        return $this;
    }
}
