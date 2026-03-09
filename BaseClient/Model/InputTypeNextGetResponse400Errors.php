<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class InputTypeNextGetResponse400Errors extends \ArrayObject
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
    protected $classificationId;
    /**
     *
     *
     * @return string|null
     */
    public function getClassificationId(): ?string
    {
        return $this->classificationId;
    }
    /**
     *
     *
     * @param string|null $classificationId
     *
     * @return self
     */
    public function setClassificationId(?string $classificationId): self
    {
        $this->initialized['classificationId'] = true;
        $this->classificationId = $classificationId;
        return $this;
    }
}
