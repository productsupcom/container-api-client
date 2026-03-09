<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class RunStorageUnspecifiedGetResponse200 extends \ArrayObject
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
    protected $message;
    /**
     *
     *
     * @var list<RunStorageUnspecifiedGetResponse200DataItem>|null
     */
    protected $data;
    /**
     *
     *
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }
    /**
     *
     *
     * @param string|null $message
     *
     * @return self
     */
    public function setMessage(?string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
     *
     *
     * @return list<RunStorageUnspecifiedGetResponse200DataItem>|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }
    /**
     *
     *
     * @param list<RunStorageUnspecifiedGetResponse200DataItem>|null $data
     *
     * @return self
     */
    public function setData(?array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}
