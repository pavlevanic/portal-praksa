<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $team = $user->currentTeam();
        $team?->load(['project.mentor', 'members', 'creator']);

        $logs = $user->internshipLogs()->with('team')->latest('log_date')->limit(5)->get();

        return view('student.dashboard', [
            'team' => $team,
            'logs' => $logs,
        ]);
    }
}
