<?php

use App\Http\Controllers\Mentor\DashboardController;
use App\Http\Controllers\Mentor\InternshipLogController;
use App\Http\Controllers\Mentor\TeamController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('teams', [TeamController::class, 'index'])->name('teams.index');
    Route::get('logs', [InternshipLogController::class, 'index'])->name('logs.index');
});