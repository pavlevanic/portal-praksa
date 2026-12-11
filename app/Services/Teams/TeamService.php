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

    public function addMember(User $actor, Team $team, string $githubUsername): User
    {
        return DB::transaction(function () use ($actor, $team, $githubUsername) {
            $team = Team::query()->with('project')->whereKey($team->id)->lockForUpdate()->firstOrFail();

            if ($team->created_by !== $actor->id) {
                throw new TeamMembershipException('Samo osnivač tima može da dodaje članove.');
            }

            if (! $team->hasProject()) {
                throw new TeamMembershipException('Tim još nema izabran projekat.');
            }

            $student = User::query()
                ->where('github_username', $githubUsername)
                ->where('role', User::ROLE_STUDENT)
                ->lockForUpdate()
                ->first();

            if ($student === null) {
                throw new TeamMembershipException('Student sa tim GitHub korisničkim imenom nije pronađen. Student mora prvo da se prijavi na portal.');
            }

            if ($student->teams()->exists()) {
                throw new TeamMembershipException('Student već pripada timu.');
            }

            $max = $team->project->max_team_size;

            if ($team->members()->count() >= $max) {
                throw new TeamMembershipException("Tim je popunjen (najviše {$max} članova).");
            }

            TeamMember::query()->create([
                'team_id' => $team->id,
                'user_id' => $student->id,
                'joined_at' => now(),
            ]);

            return $student;
        });
    }

    public function removeMember(User $actor, Team $team, User $member): void
    {
        DB::transaction(function () use ($actor, $team, $member) {
            $team = Team::query()->whereKey($team->id)->lockForUpdate()->firstOrFail();

            if ($team->created_by !== $actor->id) {
                throw new TeamMembershipException('Samo osnivač tima može da uklanja članove.');
            }

            if ($member->id === $actor->id) {
                throw new TeamMembershipException('Osnivač ne može da napusti tim.');
            }

            $removed = TeamMember::query()
                ->where('team_id', $team->id)
                ->where('user_id', $member->id)
                ->delete();

            if ($removed === 0) {
                throw new TeamMembershipException('Korisnik nije član tima.');
            }
        });
    }

    public function updateRepository(Team $team, string $url): void
    {
        $team->update(['github_repo_url' => $url]);
    }
}