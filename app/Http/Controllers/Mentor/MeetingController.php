<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Meetings\MeetingRequest;
use App\Models\Meeting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MeetingController extends Controller
{
    public function index(): View
    {
        $meetings = Meeting::query()->withCount('attendances')->orderBy('starts_at')->get();
        $studentCount = User::query()->where('role', User::ROLE_STUDENT)->count();

        return view('mentor.meetings.index', [
            'meetings' => $meetings,
            'studentCount' => $studentCount,
        ]);
    }

    public function create(): View
    {
        return view('mentor.meetings.create', ['meeting' => new Meeting]);
    }

    public function store(MeetingRequest $request): RedirectResponse
    {
        Meeting::query()->create($request->safe()->only(['title', 'starts_at', 'ends_at']) + [
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('mentor.meetings.index')->with('success', 'Termin je kreiran.');
    }

    public function edit(Meeting $meeting): View
    {
        return view('mentor.meetings.edit', ['meeting' => $meeting]);
    }

    public function update(MeetingRequest $request, Meeting $meeting): RedirectResponse
    {
        $meeting->update($request->safe()->only(['title', 'starts_at', 'ends_at']));

        return redirect()->route('mentor.meetings.index')->with('success', 'Termin je izmenjen.');
    }

    public function destroy(Meeting $meeting): RedirectResponse
    {
        $meeting->delete();

        return redirect()->route('mentor.meetings.index')->with('success', 'Termin je obrisan.');
    }
}
