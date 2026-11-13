<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi\Stream;

use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\RequestInterface;

final class GuzzleLazyFileStream
{
    /**
     * @return callable(callable): callable
     */
    public static function middleware(): callable
    {
        return static function (callable $handler): callable {
            return static function (RequestInterface $request, array $options) use ($handler): PromiseInterface {
                if (\preg_match('#/input/[^/]+/stream$#', $request->getUri()->getPath()) === 1) {
                    return $handler($request, [...$options, RequestOptions::STREAM => true]);
                }

                return $handler($request, $options);
            };
        };
    }
}
