@extends('layouts.app')

@section('title', 'Početna')

@section('content')
<style>
.dash-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
.dash-card{border:1px solid #ecebf5;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 1px 2px rgba(38,33,92,.05),0 14px 30px -22px rgba(38,33,92,.3)}
.dash-card .card-header{background:#fff;border-bottom:1px solid #ecebf5;padding:1rem 1.25rem;font-weight:700;color:#26215c}
.dash-card .card-body{padding:1.25rem}
.dash-card .card-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
.dash-card .card-footer{background:#fff;border-top:1px solid #ecebf5;padding:.85rem 1.25rem}
.dash-card .list-group-item{padding:.85rem 1.25rem;border-color:#f1f0f8;transition:background .15s}
.dash-card .list-group-item:hover{background:#faf9fd}
.dash-card .text-muted{color:#6b6a85!important}
.dash-card .btn-primary{background:#26215c;border-color:#26215c;border-radius:999px;font-weight:600;padding:.4rem 1rem;transition:transform .15s,box-shadow .15s}
.dash-card .btn-primary:hover{background:#26215c;border-color:#26215c;transform:translateY(-1px);box-shadow:0 0 0 3px #ffd23f}
.dash-card .btn-primary:focus-visible{outline:3px solid #ffd23f;outline-offset:2px;box-shadow:none}
</style>

<h1 class="h3 mb-4 dash-title">Dobrodošli, {{ auth()->user()->name }}</h1>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card dash-card h-100">
            <div class="card-header">Moj tim</div>
            <div class="card-body">
                @if($team)
                    <h5 class="card-title">{{ $team->name }}</h5>
                    <p class="mb-3">Projekat: {{ $team->project?->title ?? 'još nije izabran' }}</p>
                    <a href="{{ route('teams.show') }}" class="btn btn-sm btn-primary">Detalji tima</a>
                @else
                    <p class="text-muted">Niste član nijednog tima.</p>
                    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-primary">Izaberi projekat</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card dash-card h-100">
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
                <a href="{{ route('logs.index') }}" class="btn btn-sm btn-primary">Dnevnik prakse</a>
            </div>
        </div>
    </div>
</div>
@endsection