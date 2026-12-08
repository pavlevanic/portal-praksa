@extends('layouts.app')

@section('title', 'Projekti')

@section('content')
<h1 class="h3 mb-4">Projekti</h1>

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
                    <div class="mt-auto">
                        @if($project->mentor)
                            <p class="small mb-1">Mentor: {{ $project->mentor->name }}</p>
                        @endif
                        @if($project->team)
                            <p class="small mb-0">Tim: {{ $project->team->name }}</p>
                        @elseif(auth()->user()->isStudent() && $project->isAvailable())
                            @if($team)
                                <form method="POST" action="{{ route('projects.assign', $project) }}" class="mt-2">
                                    @csrf
                                    <button class="btn btn-sm btn-primary">Izaberi projekat</button>
                                </form>
                            @else
                                <p class="small text-muted mb-0">Za izbor projekta prvo formirajte tim.</p>
                            @endif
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