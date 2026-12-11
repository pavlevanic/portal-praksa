<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return redirect()->route(auth()->user()->isMentor() ? 'mentor.dashboard' : 'student.dashboard');
})->name('home');

require __DIR__.'/auth.php';
require __DIR__.'/student.php';
require __DIR__.'/projects.php';
require __DIR__.'/teams.php';
require __DIR__.'/logs.php';
require __DIR__.'/mentor.php';
require __DIR__.'/pdf.php';
require __DIR__.'/profile.php';
