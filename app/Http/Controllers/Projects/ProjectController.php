<?php

namespace App\Http\Controllers\Projects;

use App\Exceptions\ProjectAssignmentException;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\Projects\ProjectAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Project::class);

        $projects = Project::query()->with(['mentor', 'team'])->orderBy('title')->get();
        $team = $request->user()->isStudent() ? $request->user()->currentTeam() : null;

        return view('projects.index', [
            'projects' => $projects,
            'team' => $team,
        ]);
    }

    public function show(Request $request, Project $project): View
    {
        $project->load(['mentor', 'team.members']);
        $team = $request->user()->isStudent() ? $request->user()->currentTeam() : null;

        return view('projects.show', ['project' => $project, 'team' => $team]);
    }

    public function assign(Request $request, Project $project, ProjectAssignmentService $assignment): RedirectResponse
    {
        $this->authorize('assign', $project);

        $team = $request->user()->currentTeam();

        try {
            if ($team !== null) {
                $assignment->assign($request->user(), $team, $project);
            } else {
                $data = $request->validate(
                    ['team_name' => ['required', 'string', 'max:100']],
                    ['team_name.required' => 'Unesite naziv tima.']
                );

                $assignment->claim($request->user(), $project, $data['team_name']);
            }
        } catch (ProjectAssignmentException|TeamMembershipException $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('teams.show')->with('success', 'Projekat je rezervisan. Dodajte članove tima.');
    }
}
