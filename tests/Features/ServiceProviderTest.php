<?php

namespace Tests\Features;

use Tests\TestCase;

class ServiceProviderTest extends TestCase
{
    public function test_the_config_is_loaded()
    {
        $this->artisan('vendor:publish', [
            '--provider' => \Commnerd\LaravelPassportGroupConfig\ServiceProvider::class,
            '--force' => true,
        ]);
        $this->assertFileExists(config_path('passport_group.php'));
        unlink(config_path('passport_group.php'));
    }
}