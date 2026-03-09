<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Stream;

use MessagePack\MessagePack;
use Psr\Http\Message\StreamInterface;

class MessagePackDataCodec
{
    public static function pack(array $data): string
    {
        $packedData = MessagePack::pack($data);
        $length = \strlen($packedData);
        $lengthData = \pack('N', $length);

        return $lengthData . $packedData;
    }

    public static function unpackStream(StreamInterface $stream): \Generator
    {
        $buffer = '';

        while (!$stream->eof()) {
            $chunk = $stream->read(32 * 1024);
            if ($chunk === '') {
                break;
            }

            $buffer .= $chunk;

            while (\strlen($buffer) >= 4) {
                $lengthData = \substr($buffer, 0, 4);
                $length = \unpack('N', $lengthData)[1];

                // Check if we have the complete object
                if (strlen($buffer) < 4 + $length) {
                    break;
                }

                $msgpackData = \substr($buffer, 4, $length);
                $buffer = \substr($buffer, 4 + $length);

                try {
                    yield MessagePack::unpack($msgpackData);
                } catch (\Exception $e) {
                    throw new \RuntimeException("Invalid MessagePack data: " . $e->getMessage());
                }
            }
        }
    }
}
