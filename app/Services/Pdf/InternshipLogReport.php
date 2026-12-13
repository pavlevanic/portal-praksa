<?php

namespace App\Services\Pdf;

use App\Models\InternshipLog;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Collection;

class InternshipLogReport
{
    /**
     * @param  Collection<int, InternshipLog>  $logs
     */
    public function __construct(
        public User $student,
        public Collection $logs,
        public ?Team $team,
        public ?Project $project,
    ) {}

    public static function for(User $student): self
    {
        $logs = $student->internshipLogs()->orderBy('log_date')->get();
        $team = $student->currentTeam();
        $team?->loadMissing('project.mentor');

        return new self($student, $logs, $team, $team?->project);
    }

    public function html(?string $engine = null): string
    {
        return view('pdf.internship-log', [
            'student' => $this->student,
            'logs' => $this->logs,
            'team' => $this->team,
            'project' => $this->project,
            'engine' => $engine,
        ])->render();
    }
}
