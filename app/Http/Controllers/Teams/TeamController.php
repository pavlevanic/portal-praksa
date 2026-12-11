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
use App\Http\Requests\Teams\AddTeamMemberRequest;
use App\Models\User;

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

    public function addMember(AddTeamMemberRequest $request, TeamService $teams): RedirectResponse
    {
        $team = $request->user()->currentTeam();
        abort_if($team === null, 404);

        try {
            $member = $teams->addMember(
                $request->user(),
                $team,
                ltrim(trim($request->validated('github_username')), '@')
            );
        } catch (TeamMembershipException $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return back()->with('success', $member->name.' je dodat u tim.');
    }

    public function removeMember(Request $request, User $member, TeamService $teams): RedirectResponse
    {
        $team = $request->user()->currentTeam();
        abort_if($team === null, 404);

        try {
            $teams->removeMember($request->user(), $team, $member);
        } catch (TeamMembershipException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Član je uklonjen iz tima.');
    }
}
