@extends('layouts.app')

@section('title', 'Pregled')

@section('content')
<h1 class="h3 mb-4 app-page-title">Pregled</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card app-stat app-stat-projects text-center"><div class="card-body">
            <div class="display-6">{{ $projectCount }}</div>
            <a href="{{ route('projects.index') }}" class="stretched-link">Projekata</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card app-stat app-stat-teams text-center"><div class="card-body">
            <div class="display-6">{{ $teamCount }}</div>
            <a href="{{ route('mentor.teams.index') }}" class="stretched-link">Timova</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card app-stat app-stat-logs text-center"><div class="card-body">
            <div class="display-6">{{ $logCount }}</div>
            <a href="{{ route('mentor.logs.index') }}" class="stretched-link">Unosa u dnevnik</a>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card app-card h-100">
            <div class="card-header">Najnoviji projekti</div>
            <ul class="list-group list-group-flush">
                @forelse($projects as $project)
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                        {{ $project->title }}
                        <span class="badge {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Nema projekata.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card app-card h-100">
            <div class="card-header">Najnoviji timovi</div>
            <ul class="list-group list-group-flush">
                @forelse($teams as $team)
                    <li class="list-group-item">
                        <strong>{{ $team->name }}</strong>
                        <div class="small text-muted">{{ $team->project?->title ?? 'bez projekta' }} · članova: {{ $team->members->count() }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Nema timova.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card app-card h-100">
            <div class="card-header">Najnoviji unosi</div>
            <ul class="list-group list-group-flush">
                @forelse($logs as $log)
                    <li class="list-group-item">
                        <strong>{{ $log->user->name }}</strong> · {{ $log->log_date->format('d.m.Y.') }} · {{ $log->hours }} h
                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($log->summary, 60) }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Nema unosa.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
