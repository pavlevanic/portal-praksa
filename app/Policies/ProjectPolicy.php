<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStudent() || $user->isMentor();
    }

    public function view(User $user, Project $project): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->isMentor();
    }

    public function assign(User $user, Project $project): bool
    {
        return $user->isStudent() && $user->currentTeam() !== null;
    }
}
