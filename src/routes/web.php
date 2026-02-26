<?php

use Commnerd\LaravelSocialiteGroupConfig\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function (): void {
    Route::get('/socialite-group-config/oauth-login', [LoginController::class, 'login'])->name('socialite-group-config.oauth-login');
    Route::get('/socialite-group-config/oauth-callback', [LoginController::class, 'callback'])->name('socialite-group-config.oauth-callback');
});
