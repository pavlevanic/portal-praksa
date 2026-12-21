<?php

namespace App\Http\Controllers\Student;

use App\Exceptions\AttendanceException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Meetings\CheckinRequest;
use App\Models\Meeting;
use App\Services\Meetings\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckinController extends Controller
{
    public function show(string $token): View|RedirectResponse
    {
        $meeting = Meeting::query()->where('checkin_token', $token)->first();

        if ($meeting === null || ! $meeting->isCheckinOpen()) {
            return redirect()->route('student.meetings.index')
                ->with('error', 'QR kod više ne važi ili prijava na termin nije otvorena.');
        }

        return view('student.checkin', ['meeting' => $meeting, 'token' => $token]);
    }

    public function store(CheckinRequest $request, AttendanceService $attendance): RedirectResponse
    {
        try {
            $meeting = $request->filled('token')
                ? $attendance->checkInByToken($request->user(), $request->input('token'))
                : $attendance->checkInByCode($request->user(), $request->input('code'));
        } catch (AttendanceException $exception) {
            return redirect()->route('student.meetings.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('student.meetings.index')
            ->with('success', 'Prijavljeni ste na termin: '.$meeting->title);
    }
}