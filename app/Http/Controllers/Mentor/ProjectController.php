<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Projects\StoreProjectRequest;
use App\Services\Projects\ProjectService;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function store(StoreProjectRequest $request, ProjectService $projects): RedirectResponse
    {
        $projects->publish($request->user(), $request->validated());

        return redirect()->route('projects.index')->with('success', 'Projekat je objavljen.');
    }
}
