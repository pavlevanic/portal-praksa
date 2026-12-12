@extends('layouts.app')

@section('title', 'Početna')

@section('content')
<h1 class="h3 mb-4 app-page-title">Dobrodošli, {{ auth()->user()->name }}</h1>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card app-card h-100">
            <div class="card-header">Moj tim</div>
            <div class="card-body">
                @if($team)
                    <h5 class="card-title">{{ $team->name }}</h5>
                    <p class="mb-3">Projekat: {{ $team->project?->title ?? 'još nije izabran' }}</p>
                    <a href="{{ route('teams.show') }}" class="btn btn-sm app-btn btn-primary">Detalji tima</a>
                @else
                    <p class="text-muted">Niste član nijednog tima.</p>
                    <a href="{{ route('projects.index') }}" class="btn btn-sm app-btn btn-primary">Izaberi projekat</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card app-card h-100">
            <div class="card-header">Poslednji unosi u dnevnik</div>
            <ul class="list-group list-group-flush">
                @forelse($logs as $log)
                    <li class="list-group-item">
                        <strong>{{ $log->log_date->format('d.m.Y.') }}</strong> — {{ $log->hours }} h
                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($log->summary, 80) }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Nema unosa.</li>
                @endforelse
            </ul>
            <div class="card-footer">
                <a href="{{ route('logs.index') }}" class="btn btn-sm app-btn btn-primary">Dnevnik prakse</a>
            </div>
        </div>
    </div>
</div>
@endsection
