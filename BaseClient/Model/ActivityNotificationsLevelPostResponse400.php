<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class ActivityNotificationsLevelPostResponse400 extends \ArrayObject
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
     * @var ActivityNotificationsLevelPostResponse400Errors|null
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
     * @return ActivityNotificationsLevelPostResponse400Errors|null
     */
    public function getErrors(): ?ActivityNotificationsLevelPostResponse400Errors
    {
        return $this->errors;
    }
    /**
     *
     *
     * @param ActivityNotificationsLevelPostResponse400Errors|null $errors
     *
     * @return self
     */
    public function setErrors(?ActivityNotificationsLevelPostResponse400Errors $errors): self
    {
        $this->initialized['errors'] = true;
        $this->errors = $errors;
        return $this;
    }
}
