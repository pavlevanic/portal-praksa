@extends('layouts.app')

@section('title', 'Dnevnik prakse')

@section('content')
<div class="app-page-head">
    <h1 class="h3 app-page-title">Dnevnik prakse</h1>
    <a href="{{ route('pdf.log') }}" class="btn app-btn btn-outline-secondary">Izvezi PDF</a>
</div>

<div class="card app-card mb-4">
    <div class="card-header">Novi unos</div>
    <div class="card-body">
        @if(!$team)
            <p class="text-muted mb-3">Za unos u dnevnik potrebno je da budete član tima.</p>
            <a href="{{ route('projects.index') }}" class="btn btn-sm app-btn btn-primary">Izaberi projekat</a>
        @else
            <form method="POST" action="{{ route('logs.store') }}" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label for="log_date" class="form-label">Datum</label>
                    <input type="date" id="log_date" name="log_date" value="{{ old('log_date', now()->toDateString()) }}" class="form-control @error('log_date') is-invalid @enderror" required>
                    @error('log_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label for="hours" class="form-label">Broj sati</label>
                    <input type="number" step="0.5" min="0.5" max="12" id="hours" name="hours" value="{{ old('hours') }}" class="form-control @error('hours') is-invalid @enderror" required>
                    @error('hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="summary" class="form-label">Opis aktivnosti</label>
                    <textarea id="summary" name="summary" rows="4" class="form-control @error('summary') is-invalid @enderror" required>{{ old('summary') }}</textarea>
                    @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @include('logs._cyrillic-tools', ['target' => 'summary'])
                </div>
                <div class="col-12">
                    <label for="learned" class="form-label">Šta je naučeno (opciono)</label>
                    <textarea id="learned" name="learned" rows="3" class="form-control @error('learned') is-invalid @enderror">{{ old('learned') }}</textarea>
                    @error('learned')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @include('logs._cyrillic-tools', ['target' => 'learned'])
                </div>
                <div class="col-12">
                    <button class="btn app-btn btn-primary">Sačuvaj unos</button>
                </div>
            </form>
        @endif
    </div>
</div>

<div class="card app-card mb-3">
    <div class="card-header">Evidencija unosa</div>
    <div class="table-responsive">
        <table class="table app-table align-middle">
            <thead>
                <tr>
                    <th>Datum</th>
                    <th>Sati</th>
                    <th>Tim</th>
                    <th>Opis</th>
                    <th>Naučeno</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="text-nowrap">{{ $log->log_date->format('d.m.Y.') }}</td>
                        <td class="text-nowrap"><span class="badge app-badge">{{ $log->hours }} h</span></td>
                        <td class="text-nowrap">{{ $log->team?->name ?? '—' }}</td>
                        <td>{{ $log->summary }}</td>
                        <td>{{ $log->learned }}</td>
                        <td class="text-end text-nowrap"><a href="{{ route('logs.edit', $log) }}" class="btn btn-sm app-btn btn-outline-secondary">Izmeni</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Nema unosa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $logs->links('pagination::bootstrap-5') }}
@include('logs._cyrillic-script')
@endsection
