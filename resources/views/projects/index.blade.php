@extends('layouts.app')

@section('title', 'Projekti')

@section('content')
<div class="app-page-head">
    <h1 class="h3 app-page-title">Projekti</h1>
    @if(auth()->user()->isMentor())
        <a href="{{ route('mentor.projects.create') }}" class="btn app-btn btn-primary">Novi projekat</a>
    @endif
</div>

<div class="row g-3">
    @forelse($projects as $project)
        <div class="col-md-6 col-lg-4">
            <div class="card app-card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h5 class="card-title">{{ $project->title }}</h5>
                        <span class="badge {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
                    </div>
                    <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($project->description, 140) }}</p>
                    <div class="small mb-2">
                        <div>Tim: do {{ $project->max_team_size }} članova</div>
                        @if($project->difficulty)<div>Težina: {{ $project->difficulty }}</div>@endif
                        @if($project->stack)<div>Stack: {{ $project->stack }}</div>@endif
                    </div>
                    <div class="mt-auto">
                        @if($project->mentor)
                            <p class="small mb-1">Mentor: {{ $project->mentor->name }}</p>
                        @endif
                        @if($project->team)
                            <p class="small mb-2">Tim: {{ $project->team->name }}</p>
                        @endif
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm app-btn btn-outline-secondary">Detalji</a>
                            @if(auth()->id() === $project->mentor_id)
                                <a href="{{ route('mentor.projects.edit', $project) }}" class="btn btn-sm app-btn btn-outline-primary">Izmeni</a>
                                @elseif(auth()->user()->isStudent() && $project->isAvailable() && !$project->team && $team && !$team->hasProject())
                                <form method="POST" action="{{ route('projects.assign', $project) }}">
                                    @csrf
                                    <button class="btn btn-sm app-btn btn-primary">Izaberi projekat</button>
                                </form>
                            @endif
                        </div>
                        @if(auth()->user()->isStudent() && $project->isAvailable() && !$project->team && !$team)
                            <p class="small text-muted mt-2 mb-0">Otvorite detalje da izaberete projekat i formirate tim.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info app-alert">Nema dostupnih projekata.</div></div>
    @endforelse
</div>
@endsection
