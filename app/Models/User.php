<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'github_id', 'github_username', 'avatar_url', 'role', 'name_cyrillic', 'index_number', 'profile_completed_at'])]
class User extends Authenticatable
{
    public const ROLE_STUDENT = 'student';

    public const ROLE_MENTOR = 'mentor';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isMentor(): bool
    {
        return $this->role === self::ROLE_MENTOR;
    }

    public function roleLabel(): string
    {
        return $this->isMentor() ? 'Mentor' : 'Student';
    }

    protected function casts(): array
    {
        return [
            'profile_completed_at' => 'datetime',
        ];
    }

    public function hasCompletedProfile(): bool
    {
        return $this->profile_completed_at !== null;
    }

    public function displayName(): string
    {
        return $this->name_cyrillic ?: $this->name;
    }

    public function mentoredProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'mentor_id');
    }

    public function createdTeams(): HasMany
    {
        return $this->hasMany(Team::class, 'created_by');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(TeamMember::class);
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_members')->withPivot('joined_at');
    }

    public function currentTeam(): ?Team
    {
        return $this->teams()->orderByDesc('team_members.joined_at')->first();
    }

    public function internshipLogs(): HasMany
    {
        return $this->hasMany(InternshipLog::class);
    }

    public function meetingAttendances(): HasMany
    {
        return $this->hasMany(MeetingAttendance::class);
    }

    public function attendedMeetings(): BelongsToMany
    {
        return $this->belongsToMany(Meeting::class, 'meeting_attendances')
            ->withPivot('method', 'checked_at');
    }
}
