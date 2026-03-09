<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class AsyncFeedbackConfigPostResponse400Errors extends \ArrayObject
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
    protected $connectorConfig;
    /**
     *
     *
     * @return string|null
     */
    public function getConnectorConfig(): ?string
    {
        return $this->connectorConfig;
    }
    /**
     *
     *
     * @param string|null $connectorConfig
     *
     * @return self
     */
    public function setConnectorConfig(?string $connectorConfig): self
    {
        $this->initialized['connectorConfig'] = true;
        $this->connectorConfig = $connectorConfig;
        return $this;
    }
}
