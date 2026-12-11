@extends('layouts.app')

@section('title', 'Projekti')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Projekti</h1>
    @if(auth()->user()->isMentor())
        <a href="{{ route('mentor.projects.create') }}" class="btn btn-primary">Novi projekat</a>
    @endif
</div>

<div class="row g-3">
    @forelse($projects as $project)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start">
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
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-secondary">Detalji</a>
                            @if(auth()->id() === $project->mentor_id)
                                <a href="{{ route('mentor.projects.edit', $project) }}" class="btn btn-sm btn-outline-primary">Izmeni</a>
                                @elseif(auth()->user()->isStudent() && $project->isAvailable() && !$project->team && $team && !$team->hasProject())
                                <form method="POST" action="{{ route('projects.assign', $project) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-primary">Izaberi projekat</button>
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
        <div class="col-12"><div class="alert alert-info">Nema dostupnih projekata.</div></div>
    @endforelse
</div>
@endsection