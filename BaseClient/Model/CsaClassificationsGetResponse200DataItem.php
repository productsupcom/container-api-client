<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class CsaClassificationsGetResponse200DataItem extends \ArrayObject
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
     * @var int|null
     */
    protected $classificationId;
    /**
     *
     *
     * @var string|null
     */
    protected $classificationPath;
    /**
     *
     *
     * @return int|null
     */
    public function getClassificationId(): ?int
    {
        return $this->classificationId;
    }
    /**
     *
     *
     * @param int|null $classificationId
     *
     * @return self
     */
    public function setClassificationId(?int $classificationId): self
    {
        $this->initialized['classificationId'] = true;
        $this->classificationId = $classificationId;
        return $this;
    }
    /**
     *
     *
     * @return string|null
     */
    public function getClassificationPath(): ?string
    {
        return $this->classificationPath;
    }
    /**
     *
     *
     * @param string|null $classificationPath
     *
     * @return self
     */
    public function setClassificationPath(?string $classificationPath): self
    {
        $this->initialized['classificationPath'] = true;
        $this->classificationPath = $classificationPath;
        return $this;
    }
}
