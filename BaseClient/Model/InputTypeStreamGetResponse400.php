<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class InputTypeStreamGetResponse400 extends \ArrayObject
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
     * @var InputTypeStreamGetResponse400Errors|null
     */
    protected $errors;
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
     * @return InputTypeStreamGetResponse400Errors|null
     */
    public function getErrors(): ?InputTypeStreamGetResponse400Errors
    {
        return $this->errors;
    }
    /**
     * @param InputTypeStreamGetResponse400Errors|null $errors
     *
     * @return self
     */
    public function setErrors(?InputTypeStreamGetResponse400Errors $errors): self
    {
        $this->initialized['errors'] = true;
        $this->errors = $errors;
        return $this;
    }
}
