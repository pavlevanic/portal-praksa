<?php

namespace App\Services\Projects;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

class ProjectService
{
    public function publish(User $mentor, array $data): Project
    {
        if (! $mentor->isMentor()) {
            throw new AuthorizationException('Samo mentor može da objavi projekat.');
        }

        return Project::query()->create([
            'mentor_id' => $mentor->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => Project::STATUS_AVAILABLE,
        ]);
    }
}
