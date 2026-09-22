<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src/Service', // Target your entities folder
    ])
    // Enable automated conversion to native PHP 8 attributes
    ->withAttributesSets(
        symfony: true,
        doctrine: true
    )
    // Optional: Add general Doctrine optimization and code quality
    ->withPreparedSets(
        doctrineCodeQuality: true
    );

