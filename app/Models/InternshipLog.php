<?php

namespace App\Models;

use Database\Factories\InternshipLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'team_id', 'log_date', 'hours', 'summary', 'learned'])]
class InternshipLog extends Model
{
    /** @use HasFactory<InternshipLogFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'hours' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
