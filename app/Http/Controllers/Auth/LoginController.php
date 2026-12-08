<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        $devUsers = app()->environment('local')
            ? User::query()->orderBy('role')->orderBy('name')->get()
            : collect();

        return view('auth.login', [
            'devUsers' => $devUsers,
        ]);
    }
}
