<?php

use App\Http\Controllers\Mentor\DashboardController;
use App\Http\Controllers\Mentor\InternshipLogController;
use App\Http\Controllers\Mentor\TeamController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mentor\ProjectController;

Route::middleware(['auth', 'role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('teams', [TeamController::class, 'index'])->name('teams.index');
    Route::get('logs', [InternshipLogController::class, 'index'])->name('logs.index');
    Route::resource('projects', ProjectController::class)->except(['index', 'show']);
});