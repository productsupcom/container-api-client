<?php

use PhpCsFixer\Config;

$config = new Config();

$config->getFinder()->in([
    __DIR__ . '/src',
    __DIR__ . '/tests',
]);

return $config
    ->setRules([
        '@PSR12' => true,
        'phpdoc_add_missing_param_annotation' => [
            'only_untyped' => true,
        ],
    ])
    ->setRiskyAllowed(true)
    ->setCacheFile(__DIR__ . '/.php_cs.cache')
;
