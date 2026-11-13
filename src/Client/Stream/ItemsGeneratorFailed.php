<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Stream;

/**
 * @internal
 */
final class ItemsGeneratorFailed extends \Exception
{
    private function __construct(private readonly \Throwable $thrown)
    {
        parent::__construct('The items generator failed.', previous: $thrown);
    }

    public static function wrapping(\Throwable $thrown): self
    {
        return new self($thrown);
    }

    public function thrown(): \Throwable
    {
        return $this->thrown;
    }
}
