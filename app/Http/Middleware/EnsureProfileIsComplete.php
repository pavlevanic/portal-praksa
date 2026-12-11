<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || $user->hasCompletedProfile() || $request->routeIs('profile.*', 'logout')) {
            return $next($request);
        }

        return redirect()->route('profile.edit');
    }
}