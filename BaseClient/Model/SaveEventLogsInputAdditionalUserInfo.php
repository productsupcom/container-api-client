<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Model;

class SaveEventLogsInputAdditionalUserInfo extends \ArrayObject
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
    protected $errors;
    /**
     *
     *
     * @var string|null
     */
    protected $description;
    /**
     *
     *
     * @return string|null
     */
    public function getErrors(): ?string
    {
        return $this->errors;
    }
    /**
     *
     *
     * @param string|null $errors
     *
     * @return self
     */
    public function setErrors(?string $errors): self
    {
        $this->initialized['errors'] = true;
        $this->errors = $errors;
        return $this;
    }
    /**
     *
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     *
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
}
