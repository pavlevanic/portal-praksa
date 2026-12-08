@extends('layouts.app')

@section('title', 'Moj tim')

@section('content')
@if(!$team)
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="h3 mb-4">Formiranje tima</h1>
            <form method="POST" action="{{ route('teams.store') }}" class="card card-body shadow-sm">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Naziv tima</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary">Formiraj tim</button>
            </form>
        </div>
    </div>
@else
    <h1 class="h3 mb-4">{{ $team->name }}</h1>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header">Projekat</div>
                <div class="card-body">
                    @if($team->project)
                        <h5 class="card-title">{{ $team->project->title }}</h5>
                        <p class="text-muted">{{ $team->project->description }}</p>
                        <p class="mb-0">Mentor: {{ $team->project->mentor?->name ?? '—' }}</p>
                    @else
                        <p class="text-muted">Tim još nema izabran projekat.</p>
                        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-primary">Izaberi projekat</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header">Članovi</div>
                <ul class="list-group list-group-flush">
                    @foreach($team->members as $member)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $member->name }}@if($team->creator?->is($member)) <span class="badge text-bg-secondary">osnivač</span>@endif</span>
                            <span class="small text-muted">{{ $member->github_username }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm">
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
                            <button class="btn btn-primary">Sačuvaj link</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection