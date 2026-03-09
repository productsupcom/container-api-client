<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class UploadToTransportPostResponse400 extends \ArrayObject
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
     * @var UploadToTransportPostResponse400Errors|null
     */
    protected $errors;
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
     * @return UploadToTransportPostResponse400Errors|null
     */
    public function getErrors(): ?UploadToTransportPostResponse400Errors
    {
        return $this->errors;
    }
    /**
     *
     *
     * @param UploadToTransportPostResponse400Errors|null $errors
     *
     * @return self
     */
    public function setErrors(?UploadToTransportPostResponse400Errors $errors): self
    {
        $this->initialized['errors'] = true;
        $this->errors = $errors;
        return $this;
    }
}
