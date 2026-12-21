<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Team;
use App\Services\GitHub\GithubCommitService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, GithubCommitService $github): View
    {
        $allTeams = Team::query()->with('project')->orderBy('name')->get();
        $selectedTeam = $allTeams->firstWhere('id', (int) $request->query('team')) ?? $allTeams->first();

        return view('mentor.dashboard', [
            'projectCount' => Project::query()->count(),
            'teamCount' => $allTeams->count(),
            'projects' => Project::query()->with(['mentor', 'team'])->latest()->limit(8)->get(),
            'teams' => Team::query()->with(['project', 'members'])->latest()->limit(8)->get(),
            'allTeams' => $allTeams,
            'selectedTeam' => $selectedTeam,
            'commitFeed' => $selectedTeam ? $github->latest($selectedTeam->github_repo_url) : null,
        ]);
    }
}