<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Exception;

use Psr\Http\Message\ResponseInterface;

final class FileStreamRejected extends ApiFailureException
{
    private function __construct(
        private readonly int    $status,
        private readonly string $serverMessage,
    ) {
        parent::__construct('The container API rejected the file stream.', code: $status);
    }

    public static function fromResponse(ResponseInterface $response): self
    {
        return new self($response->getStatusCode(), self::serverMessageOf($response));
    }

    public function status(): int
    {
        return $this->status;
    }

    public function serverMessage(): string
    {
        return $this->serverMessage;
    }

    private static function serverMessageOf(ResponseInterface $response): string
    {
        $body = (string) $response->getBody();
        $message = \json_decode($body, true)['message'] ?? null;
        if (!\is_string($message)) {
            return $body;
        }

        return $message;
    }
}
