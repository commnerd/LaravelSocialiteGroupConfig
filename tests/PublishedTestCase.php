<?php

namespace Tests;

use Illuminate\Support\Facades\Artisan;
use Orchestra\Testbench\TestCase as BaseTestCase;

class PublishedTestCase extends BaseTestCase
{
    public function setUp(): void
    {
        parent::setUp();
        Artisan::call('vendor:publish', [
            '--provider' => \Commnerd\LaravelPassportGroupConfig\ServiceProvider::class,
            '--force' => true,
        ]);
    }

    public function tearDown(): void
    {
        parent::tearDown();
        unlink(config_path('passport_group.php'));
    }
}