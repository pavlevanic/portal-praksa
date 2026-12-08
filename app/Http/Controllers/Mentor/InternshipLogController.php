<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\InternshipLog;
use Illuminate\View\View;

class InternshipLogController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', InternshipLog::class);

        $logs = InternshipLog::query()->with(['user', 'team.project'])->latest('log_date')->paginate(20);

        return view('mentor.logs.index', [
            'logs' => $logs,
        ]);
    }
}
