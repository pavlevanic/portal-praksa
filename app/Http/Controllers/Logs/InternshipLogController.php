<?php

namespace App\Http\Controllers\Logs;

use App\Exceptions\InternshipLogException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Logs\StoreInternshipLogRequest;
use App\Models\InternshipLog;
use App\Services\Logs\InternshipLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InternshipLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', InternshipLog::class);

        $logs = $request->user()->internshipLogs()->with('team')->latest('log_date')->paginate(15);

        return view('logs.index', [
            'logs' => $logs,
            'team' => $request->user()->currentTeam(),
        ]);
    }

    public function store(StoreInternshipLogRequest $request, InternshipLogService $logs): RedirectResponse
    {
        try {
            $logs->record($request->user(), $request->validated());
        } catch (InternshipLogException $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return back()->with('success', 'Unos u dnevnik je sačuvan.');
    }
}
