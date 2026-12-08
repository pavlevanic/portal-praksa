<?php

namespace App\Services\Projects;

use App\Exceptions\ProjectAssignmentException;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class ProjectAssignmentService
{
    public function assign(User $actor, Team $team, Project $project): Team
    {
        try {
            return DB::transaction(function () use ($actor, $team, $project) {
                $project = Project::query()->whereKey($project->id)->lockForUpdate()->firstOrFail();
                $team = Team::query()->whereKey($team->id)->lockForUpdate()->firstOrFail();

                $isMember = $team->members()->whereKey($actor->id)->exists();

                if (! $isMember) {
                    throw new ProjectAssignmentException('Samo član tima može da rezerviše projekat.');
                }

                if (! $project->isAvailable()) {
                    throw new ProjectAssignmentException('Projekat nije slobodan.');
                }

                if ($team->hasProject()) {
                    throw new ProjectAssignmentException('Tim već ima dodeljen projekat.');
                }

                $project->update(['status' => Project::STATUS_TAKEN]);
                $team->update(['project_id' => $project->id]);

                return $team->fresh(['project']);
            });
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23000') {
                throw new ProjectAssignmentException('Projekat je u međuvremenu rezervisan.');
            }

            throw $exception;
        }
    }
}
