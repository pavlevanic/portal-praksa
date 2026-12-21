<?php

namespace App\Http\Controllers\Mentor;

use App\Exceptions\AttendanceException;
use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Services\Meetings\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class MeetingCheckinController extends Controller
{
    public function open(Meeting $meeting, AttendanceService $attendance): RedirectResponse
    {
        try {
            $attendance->openCheckin($meeting);
        } catch (AttendanceException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Prijava na termin je otvorena.');
    }

    public function close(Meeting $meeting, AttendanceService $attendance): RedirectResponse
    {
        $attendance->closeCheckin($meeting);

        return back()->with('success', 'Prijava na termin je zatvorena.');
    }

    public function status(Meeting $meeting): JsonResponse
    {
        return response()->json([
            'attendees' => $meeting->attendances()->pluck('method', 'user_id'),
        ]);
    }
}