<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Meetings\AttendanceRequest;
use App\Models\Meeting;
use App\Models\User;
use App\Services\Meetings\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MeetingAttendanceController extends Controller
{
    public function edit(Meeting $meeting): View
    {
        $students = User::query()->where('role', User::ROLE_STUDENT)->orderBy('name')->get();
        $attendances = $meeting->attendances()->get()->keyBy('user_id');

        return view('mentor.meetings.attendance', [
            'meeting' => $meeting,
            'students' => $students,
            'attendances' => $attendances,
        ]);
    }

    public function update(AttendanceRequest $request, Meeting $meeting, AttendanceService $attendance): RedirectResponse
    {
        $attendance->sync($meeting, $request->user(), $request->validated('present') ?? []);

        return redirect()
            ->route('mentor.meetings.attendance.edit', $meeting)
            ->with('success', 'Prisustvo je sačuvano.');
    }
}
