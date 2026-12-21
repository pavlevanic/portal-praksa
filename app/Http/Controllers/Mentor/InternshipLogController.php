<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\InternshipLog;
use App\Models\User;
use Illuminate\View\View;

class InternshipLogController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', InternshipLog::class);

        $requiredDays = (int) config('portal.practice.required_days', 15);

        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->with('teams.project')
            ->withCount('internshipLogs')
            ->orderByRaw('COALESCE(name_cyrillic, name)')
            ->get();

        return view('mentor.logs.index', [
            'students' => $students,
            'requiredDays' => $requiredDays,
            'completedCount' => $students->where('internship_logs_count', '>=', $requiredDays)->count(),
        ]);
    }
}