<?php

use App\Http\Controllers\Auth\DevLoginController;
use App\Http\Controllers\Auth\GitHubAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::get('/auth/github/redirect', [GitHubAuthController::class, 'redirect'])->name('auth.github.redirect');

    if (app()->environment('local')) {
        Route::post('/auth/dev/{user}', DevLoginController::class)->name('auth.dev.login');
    }
});

Route::get('/auth/github/callback', [GitHubAuthController::class, 'callback'])->name('auth.github.callback');

Route::post('/logout', LogoutController::class)->middleware('auth')->name('logout');
