<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return 'login';
})->name('login');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return 'dashboard';
})->name('dashboard');