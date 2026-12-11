<?php

use App\Http\Controllers\Projects\ProjectController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::post('/projects/{project}/assign', [ProjectController::class, 'assign'])->name('projects.assign');
});
