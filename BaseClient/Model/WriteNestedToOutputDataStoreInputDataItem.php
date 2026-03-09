<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class WriteNestedToOutputDataStoreInputDataItem extends \ArrayObject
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
    protected $productID;
    /**
     *
     *
     * @var string|null
     */
    protected $productName;
    /**
     *
     *
     * @var list<WriteNestedToOutputDataStoreInputDataItemNestedItem>|null
     */
    protected $nested;
    /**
     *
     *
     * @var bool|null
     */
    protected $restrictedData;
    /**
     *
     *
     * @return int|null
     */
    public function getProductID(): ?int
    {
        return $this->productID;
    }
    /**
     *
     *
     * @param int|null $productID
     *
     * @return self
     */
    public function setProductID(?int $productID): self
    {
        $this->initialized['productID'] = true;
        $this->productID = $productID;
        return $this;
    }
    /**
     *
     *
     * @return string|null
     */
    public function getProductName(): ?string
    {
        return $this->productName;
    }
    /**
     *
     *
     * @param string|null $productName
     *
     * @return self
     */
    public function setProductName(?string $productName): self
    {
        $this->initialized['productName'] = true;
        $this->productName = $productName;
        return $this;
    }
    /**
     *
     *
     * @return list<WriteNestedToOutputDataStoreInputDataItemNestedItem>|null
     */
    public function getNested(): ?array
    {
        return $this->nested;
    }
    /**
     *
     *
     * @param list<WriteNestedToOutputDataStoreInputDataItemNestedItem>|null $nested
     *
     * @return self
     */
    public function setNested(?array $nested): self
    {
        $this->initialized['nested'] = true;
        $this->nested = $nested;
        return $this;
    }
    /**
     *
     *
     * @return bool|null
     */
    public function getRestrictedData(): ?bool
    {
        return $this->restrictedData;
    }
    /**
     *
     *
     * @param bool|null $restrictedData
     *
     * @return self
     */
    public function setRestrictedData(?bool $restrictedData): self
    {
        $this->initialized['restrictedData'] = true;
        $this->restrictedData = $restrictedData;
        return $this;
    }
}
