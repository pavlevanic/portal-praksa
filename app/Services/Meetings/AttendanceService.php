<?php

namespace App\Services\Meetings;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function sync(Meeting $meeting, User $actor, array $presentUserIds): void
    {
        $presentUserIds = collect($presentUserIds)->map(fn ($id) => (int) $id)->unique()->values()->all();

        DB::transaction(function () use ($meeting, $actor, $presentUserIds) {
            $existing = $meeting->attendances()->pluck('user_id')->map(fn ($id) => (int) $id)->all();

            $toAdd = array_values(array_diff($presentUserIds, $existing));
            $toRemove = array_values(array_diff($existing, $presentUserIds));

            if ($toRemove !== []) {
                $meeting->attendances()->whereIn('user_id', $toRemove)->delete();
            }

            $now = now();

            foreach ($toAdd as $userId) {
                $meeting->attendances()->create([
                    'user_id' => $userId,
                    'method' => 'manual',
                    'checked_at' => $now,
                    'marked_by' => $actor->id,
                ]);
            }
        });
    }
}
