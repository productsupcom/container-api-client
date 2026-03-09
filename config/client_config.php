<?php

return [
    'openapi-file' => __DIR__ . '/container-api.json',
    'namespace' => 'Productsup\CDE\ContainerApi\BaseClient',
    'directory' => __DIR__ . '/../BaseClient',
    'strict' => false,
    'use-fixer' => true,
    'fixer-config-file' => __DIR__ . '/../.php-cs-fixer.php',
    'clean-generated' => true,
    'throw-unexpected-status-code' => true,
];
