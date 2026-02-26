<?php

namespace Commnerd\LaravelPassportGroupConfig;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/passport_group.php' => config_path('passport_group.php'),
        ], 'passport_group-config');
    }

    public function register(): void
    {
        $this->app->singleton(PassportGroupConfig::class, function ($app) {
            return new PassportGroupConfig();
        });
    }
}