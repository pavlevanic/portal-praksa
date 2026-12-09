@extends('layouts.app')

@section('title', 'Moj tim')

@section('content')
<style>
.dash-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
.dash-card{border:1px solid #ecebf5;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 1px 2px rgba(38,33,92,.05),0 14px 30px -22px rgba(38,33,92,.3)}
.dash-card .card-header{background:#fff;border-bottom:1px solid #ecebf5;padding:1rem 1.25rem;font-weight:700;color:#26215c}
.dash-card .card-body{padding:1.25rem}
.dash-card.card-body{padding:1.5rem}
.dash-card .card-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
.dash-card .list-group-item{padding:.85rem 1.25rem;border-color:#f1f0f8;transition:background .15s}
.dash-card .list-group-item:hover{background:#faf9fd}
.dash-card .text-muted{color:#6b6a85!important}
.dash-card .form-label{font-weight:600;color:#26215c}
.dash-card .form-control{border-radius:12px;border-color:#dcdaf0;padding:.65rem .9rem;transition:border-color .15s,box-shadow .15s}
.dash-card .form-control:focus{border-color:#26215c;box-shadow:0 0 0 3px rgba(255,210,63,.55)}
.dash-card .form-control.is-invalid:focus{border-color:#dc3545;box-shadow:0 0 0 3px rgba(220,53,69,.25)}
.dash-card .btn-primary{background:#26215c;border-color:#26215c;border-radius:999px;font-weight:600;padding:.5rem 1.1rem;transition:transform .15s,box-shadow .15s}
.dash-card .btn-sm.btn-primary{padding:.4rem 1rem}
.dash-card .btn-primary:hover{background:#26215c;border-color:#26215c;transform:translateY(-1px);box-shadow:0 0 0 3px #ffd23f}
.dash-card .btn-primary:focus-visible{outline:3px solid #ffd23f;outline-offset:2px;box-shadow:none}
.dash-card .badge.text-bg-secondary{background:#ffd23f!important;color:#26215c!important;border-radius:999px;font-weight:700;padding:.4em .7em}
.dash-card a:not(.btn){color:#26215c;font-weight:500;text-underline-offset:3px}
.dash-card a:not(.btn):hover{color:#6f42c1}
</style>

@if(!$team)
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="h3 mb-4 dash-title">Formiranje tima</h1>
            <form method="POST" action="{{ route('teams.store') }}" class="card card-body dash-card">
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
    <h1 class="h3 mb-4 dash-title">{{ $team->name }}</h1>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card dash-card h-100">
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
            <div class="card dash-card h-100">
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
            <div class="card dash-card">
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