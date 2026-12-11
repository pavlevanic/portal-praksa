<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Projects\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function create(): View
    {
        return view('mentor.projects.create', ['project' => new Project(['max_team_size' => 4])]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = Project::create($this->payload($request) + [
            'mentor_id' => $request->user()->id,
            'status' => Project::STATUS_AVAILABLE,
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Projekat je objavljen.');
    }

    public function edit(Request $request, Project $project): View
    {
        $this->ensureOwner($request, $project);

        return view('mentor.projects.edit', ['project' => $project->load('team')]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->ensureOwner($request, $project);

        $data = $this->payload($request);
        $members = $project->team?->members()->count() ?? 0;

        if ($data['max_team_size'] < $members) {
            return back()->withInput()->with('error', "Tim već ima {$members} članova, pa je minimum {$members}.");
        }

        if ($project->team === null && $request->filled('status')) {
            $data['status'] = $request->input('status');
        }

        $project->update($data);

        return redirect()->route('projects.show', $project)->with('success', 'Projekat je izmenjen.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $this->ensureOwner($request, $project);

        if ($project->team()->exists()) {
            return back()->with('error', 'Projekat ima tim i ne može se obrisati.');
        }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Projekat je obrisan.');
    }

    private function ensureOwner(Request $request, Project $project): void
    {
        abort_unless($project->mentor_id === $request->user()->id, 403);
    }

    private function payload(ProjectRequest $request): array
    {
        $data = $request->safe()->only(['title', 'description', 'max_team_size', 'difficulty', 'stack', 'mvp', 'bonus']);

        $data['extra'] = collect($request->input('extra', []))
            ->map(fn ($row) => ['label' => trim($row['label'] ?? ''), 'value' => trim($row['value'] ?? '')])
            ->filter(fn ($row) => $row['label'] !== '' && $row['value'] !== '')
            ->values()
            ->all();

        return $data;
    }
}