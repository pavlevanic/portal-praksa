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
use App\Http\Requests\Logs\UpdateInternshipLogRequest;
use Illuminate\Database\QueryException;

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

    public function edit(Request $request, InternshipLog $log): View
    {
        abort_unless($log->user_id === $request->user()->id, 403);

        return view('logs.edit', ['log' => $log]);
    }

    public function update(UpdateInternshipLogRequest $request, InternshipLog $log): RedirectResponse
    {
        try {
            $log->update($request->validated());
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23000') {
                return back()->with('error', 'Za taj datum već postoji unos.')->withInput();
            }

            throw $exception;
        }

        return redirect()->route('logs.index')->with('success', 'Unos je izmenjen.');
    }
}
