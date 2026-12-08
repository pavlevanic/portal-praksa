<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    public function view(User $user, Team $team): bool
    {
        return $user->isMentor() || $team->members()->whereKey($user->id)->exists();
    }

    public function update(User $user, Team $team): bool
    {
        return $user->isStudent() && $team->members()->whereKey($user->id)->exists();
    }
}
