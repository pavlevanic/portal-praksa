<?php

namespace App\Services\Logs;

use App\Exceptions\InternshipLogException;
use App\Models\InternshipLog;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class InternshipLogService
{
    public function record(User $user, array $data): InternshipLog
    {
        try {
            return DB::transaction(function () use ($user, $data) {
                $user = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
                $team = $user->currentTeam();

                if ($team === null) {
                    throw new InternshipLogException('Dnevnik se vodi samo dok ste član tima.');
                }

                $exists = InternshipLog::query()
                    ->where('user_id', $user->id)
                    ->whereDate('log_date', $data['log_date'])
                    ->lockForUpdate()
                    ->exists();

                if ($exists) {
                    throw new InternshipLogException('Za izabrani datum već postoji unos u dnevnik.');
                }

                return InternshipLog::query()->create([
                    'user_id' => $user->id,
                    'team_id' => $team->id,
                    'log_date' => $data['log_date'],
                    'hours' => $data['hours'],
                    'summary' => $data['summary'],
                    'learned' => $data['learned'],
                ]);
            });
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23000') {
                throw new InternshipLogException('Za izabrani datum već postoji unos u dnevnik.');
            }

            throw $exception;
        }
    }
}
