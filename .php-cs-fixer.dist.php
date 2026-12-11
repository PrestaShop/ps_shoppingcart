<?php

$prestashopConfig = new PrestaShop\CodingStandards\CsFixer\Config();

$config = new PhpCsFixer\Config($prestashopConfig->getName());
$config
    ->setRiskyAllowed(true)
    ->setRules(array_merge($prestashopConfig->getRules(), [
        // Same intent as the visibility_required rule of the PrestaShop config, under the name used
        // by @Symfony in PHP-CS-Fixer 3: no constant visibility while the module is linted on PHP 5.6.
        'modifier_keywords' => ['elements' => ['method', 'property']],
    ]))
    ->setUsingCache(true)
    ->getFinder()
    ->in(__DIR__)
    ->exclude('vendor');

return $config;
