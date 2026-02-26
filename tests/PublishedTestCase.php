<?php

namespace Tests;

use Illuminate\Support\Facades\Artisan;

class PublishedTestCase extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        Artisan::call('vendor:publish', [
            '--provider' => \Commnerd\LaravelSocialiteGroupConfig\ServiceProvider::class,
            '--force' => true,
        ]);
    }

    public function tearDown(): void
    {
        parent::tearDown();
        unlink(config_path('socialite_group.php'));
    }
}