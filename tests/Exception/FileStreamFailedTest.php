<?php

declare(strict_types=1);

namespace Productsup\CDE\Tests\Exception;

use PHPUnit\Framework\TestCase;
use Productsup\CDE\ContainerApi\Exception\FileStreamFailed;

final class FileStreamFailedTest extends TestCase
{
    public function testWithServerMessageHoldsTheServerMessage(): void
    {
        $exception = FileStreamFailed::withServerMessage('Reading items failed.');

        self::assertSame('Reading items failed.', $exception->serverMessage());
        self::assertSame('The file stream failed on the container API.', $exception->getMessage());
    }
}
