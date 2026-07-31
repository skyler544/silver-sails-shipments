<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

$rules = [
    '@PhpCsFixer' => true,

    'declare_strict_types' => true,
    'linebreak_after_opening_tag' => false,
    'multiline_whitespace_before_semicolons' => ['strategy' => 'no_multi_line'],
    'no_unreachable_default_argument_value' => true,
    'not_operator_with_successor_space' => true,
    'php_unit_internal_class' => false,
    'php_unit_test_class_requires_covers' => false,
    'psr_autoloading' => true,
    'trailing_comma_in_multiline' => ['elements' => ['arrays']],
    'yoda_style' => [
        'equal' => false,
        'identical' => false,
        'less_and_greater' => false,
    ],
];

$finder = Finder::create()
    ->files()
    ->in([
        __DIR__.'/app',
        __DIR__.'/bootstrap',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    ->exclude([
        'cache',
    ])
    ->append([
        __FILE__,
        __DIR__.'/artisan',
        __DIR__.'/public/index.php',
    ]);

return (new Config())
    ->setUnsupportedPhpVersionAllowed(true)
    ->setParallelConfig(ParallelConfigFactory::detect())
    ->setFinder($finder)
    ->setRules($rules)
    ->setRiskyAllowed(true)
    ->setUsingCache(true);
