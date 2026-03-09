<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class AddNotificationInput extends \ArrayObject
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
     * @var array<string, mixed>|null
     */
    protected $context;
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
     * @return array<string, mixed>|null
     */
    public function getContext(): ?iterable
    {
        return $this->context;
    }
    /**
     *
     *
     * @param array<string, mixed>|null $context
     *
     * @return self
     */
    public function setContext(?iterable $context): self
    {
        $this->initialized['context'] = true;
        $this->context = $context;
        return $this;
    }
}
