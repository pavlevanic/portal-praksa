<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['mentor_id', 'title', 'description', 'max_team_size', 'difficulty', 'stack', 'mvp', 'bonus', 'extra', 'status'])]
class Project extends Model
{
    public const DIFFICULTIES = ['Lako', 'Srednje', 'Srednje–Teško', 'Teško'];

    protected function casts(): array
    {
        return ['extra' => 'array'];
    }

    public function mvpItems(): array
    {
        return $this->lines($this->mvp);
    }

    public function bonusItems(): array
    {
        return $this->lines($this->bonus);
    }

    private function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_TAKEN = 'taken';

    public const STATUS_ARCHIVED = 'archived';

    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function isTaken(): bool
    {
        return $this->status === self::STATUS_TAKEN;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'Slobodan',
            self::STATUS_TAKEN => 'Zauzet',
            self::STATUS_ARCHIVED => 'Arhiviran',
            default => $this->status,
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'text-bg-success',
            self::STATUS_TAKEN => 'text-bg-secondary',
            self::STATUS_ARCHIVED => 'text-bg-dark',
            default => 'text-bg-light',
        };
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function team(): HasOne
    {
        return $this->hasOne(Team::class);
    }
}
