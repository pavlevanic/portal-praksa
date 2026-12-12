@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <a href="{{ route('projects.index') }}" class="app-back small">&larr; Svi projekti</a>
        <h1 class="h3 mt-1 mb-0 app-page-title">{{ $project->title }}</h1>
    </div>
    <span class="badge {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card app-card mb-3">
            <div class="card-header">Opis</div>
            <div class="card-body">{!! nl2br(e($project->description)) !!}</div>
        </div>

        @if($project->mvpItems())
            <div class="card app-card mb-3">
                <div class="card-header">MVP</div>
                <ul class="list-group list-group-flush">
                    @foreach($project->mvpItems() as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($project->bonusItems())
            <div class="card app-card mb-3">
                <div class="card-header">Bonus</div>
                <ul class="list-group list-group-flush">
                    @foreach($project->bonusItems() as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card app-card mb-3">
            <div class="card-header">Informacije</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><div class="small text-muted">Tim</div>do {{ $project->max_team_size }} članova</li>
                @if($project->difficulty)
                    <li class="list-group-item"><div class="small text-muted">Težina</div>{{ $project->difficulty }}</li>
                @endif
                @if($project->stack)
                    <li class="list-group-item"><div class="small text-muted">Stack</div>{{ $project->stack }}</li>
                @endif
                @foreach($project->extra ?? [] as $row)
                    <li class="list-group-item"><div class="small text-muted">{{ $row['label'] }}</div>{{ $row['value'] }}</li>
                @endforeach
                @if($project->mentor)
                    <li class="list-group-item"><div class="small text-muted">Mentor</div>{{ $project->mentor->name }}</li>
                @endif
            </ul>
        </div>

        <div class="card app-card">
            <div class="card-body">
            @if($project->team)
                    <div class="small text-muted">Tim</div>
                    <div class="mb-0">{{ $project->team->name }} ({{ $project->team->members->count() }}/{{ $project->max_team_size }})</div>
                @elseif(auth()->user()->isStudent() && $project->isAvailable())
                    @if(!$team)
                        <form method="POST" action="{{ route('projects.assign', $project) }}">
                            @csrf
                            <label for="team_name" class="form-label">Naziv tima</label>
                            <input type="text" id="team_name" name="team_name" value="{{ old('team_name') }}" class="form-control mb-2 @error('team_name') is-invalid @enderror" required>
                            @error('team_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <button class="btn app-btn btn-primary w-100">Izaberi projekat i formiraj tim</button>
                            <div class="form-text">Kolege dodajete posle izbora, do {{ $project->max_team_size }} članova.</div>
                        </form>
                    @elseif(!$team->hasProject())
                        <form method="POST" action="{{ route('projects.assign', $project) }}">
                            @csrf
                            <button class="btn app-btn btn-primary w-100">Izaberi projekat</button>
                        </form>
                    @else
                        <p class="small text-muted mb-0">Vaš tim već ima projekat.</p>
                    @endif
                @else
                    <p class="small text-muted mb-0">Projekat je slobodan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
