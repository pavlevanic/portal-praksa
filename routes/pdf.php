<?php

use App\Http\Controllers\Pdf\InternshipLogPdfController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('pdf')->name('pdf.')->group(function () {
    Route::get('log', [InternshipLogPdfController::class, 'show'])->middleware('role:student')->name('log');
    Route::get('students/{student}', [InternshipLogPdfController::class, 'showForMentor'])->middleware('role:mentor')->name('student');
});