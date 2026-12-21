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
        <div class="card app-card h-100">
            <div class="card-body">
                <form method="GET" action="{{ route('mentor.dashboard') }}">
                    <label for="team" class="form-label small text-muted mb-1">Tim za prikaz commit-ova</label>
                    <select id="team" name="team" class="form-select" onchange="this.form.submit()" @disabled($allTeams->isEmpty())>
                        @forelse($allTeams as $team)
                            <option value="{{ $team->id }}" @selected($selectedTeam?->id === $team->id)>{{ $team->name }}</option>
                        @empty
                            <option>Nema timova</option>
                        @endforelse
                    </select>
                    <noscript><button class="btn btn-sm btn-primary mt-2">Prikaži</button></noscript>
                </form>
            </div>
        </div>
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
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Commit-ovi tima</span>
                @if($commitFeed && $commitFeed['url'])
                    <a href="{{ $commitFeed['url'] }}" target="_blank" rel="noopener" class="small">{{ $commitFeed['repo'] }}</a>
                @endif
            </div>
            <ul class="list-group list-group-flush">
                @if(!$selectedTeam)
                    <li class="list-group-item text-muted">Nema timova.</li>
                @elseif($commitFeed['error'])
                    <li class="list-group-item text-muted">{{ $commitFeed['error'] }}</li>
                @else
                    @forelse($commitFeed['commits'] as $commit)
                        <li class="list-group-item">
                            <div class="d-flex gap-2">
                                @if($commit['avatar'])
                                    <img src="{{ $commit['avatar'] }}" alt="" width="24" height="24" class="rounded-circle mt-1" loading="lazy">
                                @endif
                                <div class="text-break">
                                    <a href="{{ $commit['url'] }}" target="_blank" rel="noopener" class="text-decoration-none">{{ $commit['message'] }}</a>
                                    <div class="small text-muted">{{ $commit['author'] }} · {{ $commit['date'] }} · <code>{{ $commit['sha'] }}</code></div>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Nema commit-ova.</li>
                    @endforelse
                @endif
            </ul>
        </div>
    </div>
</div>
@endsection
