<?php

namespace App\Services\Teams;

use App\Exceptions\TeamMembershipException;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TeamService
{
    public function create(User $owner, string $name): Team
    {
        return DB::transaction(function () use ($owner, $name) {
            $owner = User::query()->whereKey($owner->id)->lockForUpdate()->firstOrFail();

            if ($owner->teams()->exists()) {
                throw new TeamMembershipException('Već pripadate timu.');
            }

            $team = Team::query()->create([
                'name' => $name,
                'created_by' => $owner->id,
            ]);

            TeamMember::query()->create([
                'team_id' => $team->id,
                'user_id' => $owner->id,
                'joined_at' => now(),
            ]);

            return $team->load('members');
        });
    }

    public function updateRepository(Team $team, string $url): void
    {
        $team->update(['github_repo_url' => $url]);
    }
}
