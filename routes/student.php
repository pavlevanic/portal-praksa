<?php

use App\Http\Controllers\Student\AttendanceController;
use App\Http\Controllers\Student\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\CheckinController;

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('student.dashboard');
    Route::get('/meetings', AttendanceController::class)->name('student.meetings.index');
    Route::get('/prisustvo/{token}', [CheckinController::class, 'show'])->name('student.checkin.show');
    Route::post('/prisustvo', [CheckinController::class, 'store'])->middleware('throttle:10,1')->name('student.checkin.store');
});
