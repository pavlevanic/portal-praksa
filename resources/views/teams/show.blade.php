@extends('layouts.app')

@section('title', 'Moj tim')

@section('content')
@if(!$team)
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-body app-card text-center">
                <h1 class="h4 mb-3 app-page-title">Niste član nijednog tima</h1>
                <p class="text-muted">Tim se formira izborom projekta.</p>
                <a href="{{ route('projects.index') }}" class="btn app-btn btn-primary">Pogledaj projekte</a>
            </div>
        </div>
    </div>
@else
    @php
        $isOwner = $team->created_by === auth()->id();
        $max = $team->project?->max_team_size;
        $count = $team->members->count();
    @endphp

    <h1 class="h3 mb-4 app-page-title">{{ $team->name }}</h1>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card app-card h-100">
                <div class="card-header">Projekat</div>
                <div class="card-body">
                    @if($team->project)
                        <h5 class="card-title"><a href="{{ route('projects.show', $team->project) }}" class="text-decoration-none">{{ $team->project->title }}</a></h5>
                        <p class="text-muted">{{ \Illuminate\Support\Str::limit($team->project->description, 200) }}</p>
                        <p class="mb-0">Mentor: {{ $team->project->mentor?->name ?? '—' }}</p>
                    @else
                        <p class="text-muted">Tim još nema izabran projekat.</p>
                        <a href="{{ route('projects.index') }}" class="btn btn-sm app-btn btn-primary">Izaberi projekat</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card app-card h-100">
                <div class="card-header d-flex justify-content-between">
                    <span>Članovi</span>
                    <span class="small text-muted">{{ $count }}@if($max)/{{ $max }}@endif</span>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach($team->members as $member)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <span>
                                {{ $member->name }}
                                @if($team->creator?->is($member)) <span class="badge text-bg-secondary">osnivač</span>@endif
                                <span class="small text-muted ms-1">{{ $member->github_username }}</span>
                            </span>
                            @if($isOwner && !$team->creator?->is($member))
                                <form method="POST" action="{{ route('teams.members.destroy', $member) }}" onsubmit="return confirm('Ukloniti člana iz tima?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm app-btn btn-outline-danger">Ukloni</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
                @if($isOwner && $team->project)
                    <div class="card-footer">
                        @if($count < $max)
                            <form method="POST" action="{{ route('teams.members.store') }}" class="row g-2">
                                @csrf
                                <div class="col-sm-8">
                                    <input type="text" name="github_username" value="{{ old('github_username') }}" placeholder="GitHub korisničko ime kolege" class="form-control form-control-sm @error('github_username') is-invalid @enderror" required>
                                    @error('github_username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-4 d-grid">
                                    <button class="btn btn-sm app-btn btn-primary">Dodaj</button>
                                </div>
                            </form>
                            <div class="form-text">Kolega mora prvo da se prijavi na portal.</div>
                        @else
                            <span class="small text-muted">Tim je popunjen.</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12">
            <div class="card app-card">
                <div class="card-header">GitHub repozitorijum</div>
                <div class="card-body">
                    @if($team->github_repo_url)
                        <p>Trenutni link: <a href="{{ $team->github_repo_url }}" target="_blank" rel="noopener">{{ $team->github_repo_url }}</a></p>
                    @endif
                    <form method="POST" action="{{ route('teams.repository.update') }}" class="row g-2">
                        @csrf
                        @method('PUT')
                        <div class="col-md-9">
                            <input type="url" name="github_repo_url" value="{{ old('github_repo_url', $team->github_repo_url) }}" placeholder="https://github.com/korisnik/repozitorijum" class="form-control @error('github_repo_url') is-invalid @enderror" required>
                            @error('github_repo_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 d-grid">
                            <button class="btn app-btn btn-primary">Sačuvaj link</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
