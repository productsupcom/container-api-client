<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

class SaveAsyncFeedbackConfigFailed extends \Exception implements ContainerApiException
{
    private function __construct(\Throwable $previous)
    {
        parent::__construct(
            message: 'Failed to save async feedback config.',
            code: $previous->getCode(),
            previous: $previous,
        );
    }

    public static function withPrevious(\Throwable $throwable): self
    {
        return new self($throwable);
    }
}
