<?php

namespace App\Policies;

use App\Models\InternshipLog;
use App\Models\User;

class InternshipLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStudent() || $user->isMentor();
    }

    public function view(User $user, InternshipLog $log): bool
    {
        return $user->isMentor() || $user->id === $log->user_id;
    }

    public function create(User $user): bool
    {
        return $user->isStudent() && $user->currentTeam() !== null;
    }
}
