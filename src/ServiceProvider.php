<?php

namespace Commnerd\LaravelSocialiteGroupConfig;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        $router = $this->app->make(\Illuminate\Routing\Router::class);

        $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
        $kernel->pushMiddleware(SocialiteGroupConfigMiddleware::class);

        $this->loadRoutesFrom(__DIR__.'/routes/web.php');

        $this->publishes([
            __DIR__.'/config/socialite_group.php' => config_path('socialite_group.php'),
        ], 'socialite_group-config');
    }

    public function register(): void
    {
        $this->app->singleton(SocialiteGroupConfig::class, function ($app) {
            return new SocialiteGroupConfig();
        });

        $this->app->bind('socialite_group.oauth_user_resolver', function ($app) {
            if (! class_exists(\Laravel\Socialite\Facades\Socialite::class)) {
                throw new \RuntimeException('The laravel/socialite package is required for OAuth login.');
            }

            return function () use ($app) {
                return \Laravel\Socialite\Facades\Socialite::driver(
                    config('socialite_group.default_client')
                )->user();
            };
        });
    }
}
