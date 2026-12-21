<?php

namespace App\Services\Meetings;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Exceptions\AttendanceException;
use App\Models\MeetingAttendance;
use Illuminate\Support\Str;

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
    public function openCheckin(Meeting $meeting): Meeting
    {
        if ($meeting->hasEnded()) {
            throw new AttendanceException('Termin je završen.');
        }

        $meeting->update([
            'checkin_token' => Str::random(48),
            'checkin_code' => $this->uniqueCode(),
            'checkin_opens_at' => now(),
            'checkin_expires_at' => $meeting->ends_at,
        ]);

        return $meeting;
    }

    public function closeCheckin(Meeting $meeting): void
    {
        $meeting->update([
            'checkin_token' => null,
            'checkin_code' => null,
            'checkin_expires_at' => now(),
        ]);
    }

    public function checkInByToken(User $student, string $token): Meeting
    {
        return $this->checkIn($student, Meeting::query()->where('checkin_token', $token)->first(), 'qr');
    }

    public function checkInByCode(User $student, string $code): Meeting
    {
        return $this->checkIn($student, Meeting::query()->where('checkin_code', $code)->first(), 'code');
    }

    private function checkIn(User $student, ?Meeting $meeting, string $method): Meeting
    {
        if ($meeting === null || ! $meeting->isCheckinOpen()) {
            throw new AttendanceException('Kod nije ispravan ili prijava na termin nije otvorena.');
        }

        MeetingAttendance::query()->firstOrCreate(
            ['meeting_id' => $meeting->id, 'user_id' => $student->id],
            ['method' => $method, 'checked_at' => now()]
        );

        return $meeting;
    }

    private function uniqueCode(): string
    {
        do {
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (Meeting::query()->where('checkin_code', $code)->exists());

        return $code;
    }
}
