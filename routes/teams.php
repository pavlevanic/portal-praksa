<?php

use App\Http\Controllers\Teams\TeamController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:student'])->prefix('team')->name('teams.')->group(function () {
    Route::get('/', [TeamController::class, 'show'])->name('show');
    Route::post('/', [TeamController::class, 'store'])->name('store');
    Route::put('repository', [TeamController::class, 'updateRepository'])->name('repository.update');
    Route::post('members', [TeamController::class, 'addMember'])->name('members.store');
    Route::delete('members/{member}', [TeamController::class, 'removeMember'])->name('members.destroy');
});