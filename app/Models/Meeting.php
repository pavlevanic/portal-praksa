<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'starts_at', 'ends_at', 'created_by', 'checkin_token', 'checkin_opens_at', 'checkin_expires_at','checkin_code'])]
class Meeting extends Model
{
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'checkin_opens_at' => 'datetime',
            'checkin_expires_at' => 'datetime',
        ];
    }

    public function hasStarted(): bool
    {
        return $this->starts_at->lte(now());
    }

    public function hasEnded(): bool
    {
        return $this->ends_at->lte(now());
    }

    public function isOngoing(): bool
    {
        return $this->hasStarted() && ! $this->hasEnded();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(MeetingAttendance::class);
    }

    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'meeting_attendances')
            ->withPivot('method', 'checked_at');
    }

    public function isCheckinArmed(): bool
    {
        return $this->checkin_token !== null
            && $this->checkin_expires_at !== null
            && now()->lessThanOrEqualTo($this->checkin_expires_at);
    }

    public function isCheckinOpen(): bool
    {
        return $this->isCheckinArmed() && now()->greaterThanOrEqualTo($this->starts_at);
    }
}
