<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

/*
 * JanePHP is internally using ArrayObject since v7.
 * This breaks backwards compatibility for us.
 * This adapter recursively transforms ArrayObject into arrays.
 * Used in ContainerApi class
 */
class ArrayObjectToArrayAdapter
{
    public function toArray(\ArrayObject|array $arrayObject): array
    {
        $array = [];

        if ($arrayObject instanceof \ArrayObject) {
            $source = $arrayObject->getArrayCopy();
        } else {
            $source = $arrayObject;
        }

        foreach ($source as $key => $value) {
            if ($value instanceof \ArrayObject) {
                $array[$key] = $this->toArray($value);
            } else {
                $array[$key] = $value;
            }
        }

        return $array;
    }
}
