<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Runtime\Client;

use Symfony\Component\OptionsResolver\Options;

interface CustomQueryResolver
{
    public function __invoke(Options $options, $value);
}
