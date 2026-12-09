@extends('layouts.app')

@section('title', 'Pregled')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&display=swap" rel="stylesheet">
<style>
.dash-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
.dash-stat{border:1px solid #ecebf5;border-radius:16px;overflow:hidden;position:relative;background:#fff;box-shadow:0 1px 2px rgba(38,33,92,.05),0 14px 30px -22px rgba(38,33,92,.35);transition:transform .15s,box-shadow .15s}
.dash-stat:hover{transform:translateY(-2px);box-shadow:0 1px 2px rgba(38,33,92,.05),0 20px 36px -22px rgba(38,33,92,.45)}
.dash-stat::before{content:"";position:absolute;left:0;top:0;bottom:0;width:6px;background:var(--accent)}
.dash-stat .card-body{padding:1.5rem 1rem}
.dash-stat .display-6{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;color:#26215c;letter-spacing:-.03em}
.dash-stat a{color:#6b6a85;font-weight:500}
.dash-stat a:hover{color:#26215c}
.stat-projects{--accent:#26215c}
.stat-teams{--accent:#ffd23f}
.stat-logs{--accent:#6f42c1}
.dash-card{border:1px solid #ecebf5;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 1px 2px rgba(38,33,92,.05),0 14px 30px -22px rgba(38,33,92,.3)}
.dash-card .card-header{background:#fff;border-bottom:1px solid #ecebf5;padding:1rem 1.25rem;font-weight:700;color:#26215c}
.dash-card .list-group-item{padding:.85rem 1.25rem;border-color:#f1f0f8;transition:background .15s}
.dash-card .list-group-item:hover{background:#faf9fd}
.dash-card .badge{border-radius:999px;font-weight:600;padding:.4em .75em}
.dash-card .text-muted{color:#6b6a85!important}
</style>

<h1 class="h3 mb-4 dash-title">Pregled</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card dash-stat stat-projects text-center"><div class="card-body">
            <div class="display-6">{{ $projectCount }}</div>
            <a href="{{ route('projects.index') }}" class="stretched-link text-decoration-none">Projekata</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card dash-stat stat-teams text-center"><div class="card-body">
            <div class="display-6">{{ $teamCount }}</div>
            <a href="{{ route('mentor.teams.index') }}" class="stretched-link text-decoration-none">Timova</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card dash-stat stat-logs text-center"><div class="card-body">
            <div class="display-6">{{ $logCount }}</div>
            <a href="{{ route('mentor.logs.index') }}" class="stretched-link text-decoration-none">Unosa u dnevnik</a>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card dash-card h-100">
            <div class="card-header">Najnoviji projekti</div>
            <ul class="list-group list-group-flush">
                @forelse($projects as $project)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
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
        <div class="card dash-card h-100">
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
        <div class="card dash-card h-100">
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