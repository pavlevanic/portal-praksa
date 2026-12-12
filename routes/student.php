<?php

use App\Http\Controllers\Student\AttendanceController;
use App\Http\Controllers\Student\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('student.dashboard');
    Route::get('/meetings', AttendanceController::class)->name('student.meetings.index');
});
