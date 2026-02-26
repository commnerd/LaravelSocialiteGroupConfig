<?php

namespace Tests\Features;

use Tests\TestCase;

class ServiceProviderTest extends TestCase
{
    public function test_the_config_is_loaded()
    {
        $this->artisan('vendor:publish', [
            '--provider' => \Commnerd\LaravelSocialiteGroupConfig\ServiceProvider::class,
            '--force' => true,
        ]);
        $this->assertFileExists(config_path('socialite_group.php'));
        unlink(config_path('socialite_group.php'));
    }
}