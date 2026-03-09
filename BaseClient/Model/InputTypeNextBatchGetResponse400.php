<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class InputTypeNextBatchGetResponse400 extends \ArrayObject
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
     * @var InputTypeNextBatchGetResponse400Errors|null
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
     * @return InputTypeNextBatchGetResponse400Errors|null
     */
    public function getErrors(): ?InputTypeNextBatchGetResponse400Errors
    {
        return $this->errors;
    }
    /**
     *
     *
     * @param InputTypeNextBatchGetResponse400Errors|null $errors
     *
     * @return self
     */
    public function setErrors(?InputTypeNextBatchGetResponse400Errors $errors): self
    {
        $this->initialized['errors'] = true;
        $this->errors = $errors;
        return $this;
    }
}
