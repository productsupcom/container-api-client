<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\Exception;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\Exception\FileStreamRejected;

final class FileStreamRejectedTest extends TestCase
{
    public function testFromResponseWithJsonMessageHoldsTheStatusAndTheServerMessage(): void
    {
        $response = new Response(409, ['Content-Type' => 'application/json'], '{"message": "File size reached maximum."}');

        $exception = FileStreamRejected::fromResponse($response);

        self::assertSame(409, $exception->status());
        self::assertSame('File size reached maximum.', $exception->serverMessage());
        self::assertSame(409, $exception->getCode());
        self::assertSame('The container API rejected the file stream.', $exception->getMessage());
    }

    public function testFromResponseWithPlainTextBodyHoldsTheBodyAsTheServerMessage(): void
    {
        $response = new Response(500, ['Content-Type' => 'text/plain'], 'Internal Server Error');

        $exception = FileStreamRejected::fromResponse($response);

        self::assertSame('Internal Server Error', $exception->serverMessage());
    }

    public function testFromResponseWithNonStringJsonMessageHoldsTheBodyAsTheServerMessage(): void
    {
        $response = new Response(400, ['Content-Type' => 'application/json'], '{"message": ["Bad request."]}');

        $exception = FileStreamRejected::fromResponse($response);

        self::assertSame('{"message": ["Bad request."]}', $exception->serverMessage());
    }
}
