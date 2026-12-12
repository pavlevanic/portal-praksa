<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __invoke(Request $request): View
    {
        $meetings = Meeting::query()->orderBy('starts_at')->get();
        $attendedIds = $request->user()->meetingAttendances()->pluck('meeting_id');

        return view('student.meetings', [
            'meetings' => $meetings,
            'attendedIds' => $attendedIds,
            'presentCount' => $meetings->whereIn('id', $attendedIds->all())->count(),
            'totalCount' => $meetings->count(),
        ]);
    }
}
