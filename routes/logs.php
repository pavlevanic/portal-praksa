<?php

use App\Http\Controllers\Logs\InternshipLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:student'])->prefix('logs')->name('logs.')->group(function () {
    Route::get('/', [InternshipLogController::class, 'index'])->name('index');
    Route::post('/', [InternshipLogController::class, 'store'])->name('store');
    Route::get('{log}/edit', [InternshipLogController::class, 'edit'])->name('edit');
    Route::put('{log}', [InternshipLogController::class, 'update'])->name('update');
});