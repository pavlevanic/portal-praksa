<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\InternshipLog;
use App\Models\Project;
use App\Models\Team;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('mentor.dashboard', [
            'projectCount' => Project::query()->count(),
            'teamCount' => Team::query()->count(),
            'logCount' => InternshipLog::query()->count(),
            'projects' => Project::query()->with(['mentor', 'team'])->latest()->limit(8)->get(),
            'teams' => Team::query()->with(['project', 'members'])->latest()->limit(8)->get(),
            'logs' => InternshipLog::query()->with(['user', 'team'])->latest('log_date')->limit(8)->get(),
        ]);
    }
}
