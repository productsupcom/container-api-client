<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class SaveAsyncFeedbackConfigInput extends \ArrayObject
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
     * @var array<string, mixed>|null
     */
    protected $connectorConfig;
    /**
     *
     *
     * @var array<string, mixed>|null
     */
    protected $serviceConfig;
    /**
     *
     *
     * @return array<string, mixed>|null
     */
    public function getConnectorConfig(): ?iterable
    {
        return $this->connectorConfig;
    }
    /**
     *
     *
     * @param array<string, mixed>|null $connectorConfig
     *
     * @return self
     */
    public function setConnectorConfig(?iterable $connectorConfig): self
    {
        $this->initialized['connectorConfig'] = true;
        $this->connectorConfig = $connectorConfig;
        return $this;
    }
    /**
     *
     *
     * @return array<string, mixed>|null
     */
    public function getServiceConfig(): ?iterable
    {
        return $this->serviceConfig;
    }
    /**
     *
     *
     * @param array<string, mixed>|null $serviceConfig
     *
     * @return self
     */
    public function setServiceConfig(?iterable $serviceConfig): self
    {
        $this->initialized['serviceConfig'] = true;
        $this->serviceConfig = $serviceConfig;
        return $this;
    }
}
