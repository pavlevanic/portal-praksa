<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $teams = Team::query()->with(['project', 'members', 'creator'])->orderBy('name')->get();

        return view('mentor.teams.index', [
            'teams' => $teams,
        ]);
    }
}
