<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class UploadToTransportPostResponse202 extends \ArrayObject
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
    protected $message;
    /**
     * @var UploadToTransportPostResponse202Data|null
     */
    protected $data;
    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }
    /**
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
     * @return UploadToTransportPostResponse202Data|null
     */
    public function getData(): ?UploadToTransportPostResponse202Data
    {
        return $this->data;
    }
    /**
     * @param UploadToTransportPostResponse202Data|null $data
     *
     * @return self
     */
    public function setData(?UploadToTransportPostResponse202Data $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}
