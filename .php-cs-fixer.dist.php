<?php

return (new PhpCsFixer\Config())
    ->setRules([
        '@PER-CS' => true,
        // unindents PHP that's nested inside of HTML
        'statement_indentation' => false,
    ])
    ->setUsingCache(false)
    ->setFinder((new PhpCsFixer\Finder())->in(__DIR__ . '/src')->append([__FILE__]));
