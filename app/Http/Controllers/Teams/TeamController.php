<?php

namespace App\Http\Controllers\Teams;

use App\Exceptions\TeamMembershipException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teams\StoreTeamRequest;
use App\Http\Requests\Teams\UpdateGithubRepoRequest;
use App\Services\Teams\TeamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function show(Request $request): View
    {
        $team = $request->user()->currentTeam();
        $team?->load(['project.mentor', 'members', 'creator']);

        return view('teams.show', [
            'team' => $team,
        ]);
    }

    public function store(StoreTeamRequest $request, TeamService $teams): RedirectResponse
    {
        try {
            $teams->create($request->user(), $request->validated('name'));
        } catch (TeamMembershipException $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('teams.show')->with('success', 'Tim je formiran.');
    }

    public function updateRepository(UpdateGithubRepoRequest $request, TeamService $teams): RedirectResponse
    {
        $team = $request->user()->currentTeam();
        abort_if($team === null, 404);

        $teams->updateRepository($team, $request->validated('github_repo_url'));

        return back()->with('success', 'Link ka GitHub repozitorijumu je sačuvan.');
    }
}
