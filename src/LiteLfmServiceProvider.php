<?php

namespace Pakura\Lfm;

use Illuminate\Support\ServiceProvider;

class LiteLfmServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/lite-lfm.php', 'lite-lfm');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/lite-lfm.php' => config_path('lite-lfm.php'),
        ], 'lite-lfm-config');

        $this->publishes([
            __DIR__.'/resources/views' => resource_path('views/vendor/lite-lfm'),
        ], 'lite-lfm-views');

        $this->publishes([
            __DIR__.'/public' => public_path('vendor/lite-lfm'),
        ], 'lite-lfm-assets');

        $this->loadRoutesFrom(__DIR__ . '/Http/routes.php');
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'lfm');
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');
    }
}
