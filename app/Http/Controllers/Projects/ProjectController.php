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

    public function assign(Request $request, Project $project, ProjectAssignmentService $assignment): RedirectResponse
    {
        $team = $request->user()->currentTeam();

        if ($team === null) {
            return back()->with('error', 'Niste član nijednog tima.');
        }

        $this->authorize('assign', $project);

        try {
            $assignment->assign($request->user(), $team, $project);
        } catch (ProjectAssignmentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Projekat je rezervisan za vaš tim.');
    }
}
