<?php

declare(strict_types=1);

namespace URLCV\SourceMapChecker\Laravel;

use Illuminate\Support\ServiceProvider;

class SourceMapCheckerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'source-map-checker');
    }
}
