@extends('layouts.app')

@section('title', 'Dnevnik prakse')

@section('content')
<style>
.dash-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
.dash-card{border:1px solid #ecebf5;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 1px 2px rgba(38,33,92,.05),0 14px 30px -22px rgba(38,33,92,.3)}
.dash-card .card-header{background:#fff;border-bottom:1px solid #ecebf5;padding:1rem 1.25rem;font-weight:700;color:#26215c}
.dash-card .card-body{padding:1.25rem}
.dash-card .text-muted{color:#6b6a85!important}
.dash-card .form-label{font-weight:600;color:#26215c}
.dash-card .form-control{border-radius:12px;border-color:#dcdaf0;padding:.65rem .9rem;transition:border-color .15s,box-shadow .15s}
.dash-card .form-control:focus{border-color:#26215c;box-shadow:0 0 0 3px rgba(255,210,63,.55)}
.dash-card .form-control.is-invalid:focus{border-color:#dc3545;box-shadow:0 0 0 3px rgba(220,53,69,.25)}
.dash-card .btn-primary,.dash-btn-primary{background:#26215c;border-color:#26215c;border-radius:999px;font-weight:600;padding:.5rem 1.15rem;color:#fff;transition:transform .15s,box-shadow .15s}
.dash-card .btn-sm.btn-primary{padding:.4rem 1rem}
.dash-card .btn-primary:hover,.dash-btn-primary:hover{background:#26215c;border-color:#26215c;color:#fff;transform:translateY(-1px);box-shadow:0 0 0 3px #ffd23f}
.dash-card .btn-primary:focus-visible,.dash-btn-primary:focus-visible{outline:3px solid #ffd23f;outline-offset:2px;box-shadow:none}
.dash-btn-outline{border:1px solid #dcdaf0;background:#fff;color:#26215c;border-radius:999px;font-weight:600;padding:.48rem 1.1rem;transition:transform .15s,box-shadow .15s,border-color .15s,background .15s}
.dash-btn-outline:hover{background:#faf9fd;border-color:#26215c;color:#26215c;transform:translateY(-1px);box-shadow:0 0 0 3px rgba(255,210,63,.55)}
.dash-table{margin-bottom:0}
.dash-table thead th{background:#faf9fd;color:#26215c;font-weight:700;font-size:.82rem;text-transform:uppercase;letter-spacing:.03em;border-bottom:1px solid #ecebf5;padding:.85rem 1.15rem;white-space:nowrap}
.dash-table tbody td{padding:.9rem 1.15rem;border-color:#f1f0f8;vertical-align:top}
.dash-table tbody tr{transition:background .15s}
.dash-table tbody tr:hover{background:#faf9fd}
.dash-badge-hours{background:#ffd23f!important;color:#26215c!important;border-radius:999px;font-weight:700;padding:.38em .7em;font-size:.8rem}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 dash-title">Dnevnik prakse</h1>
    <a href="{{ route('pdf.log') }}" class="btn dash-btn-outline">Izvezi PDF</a>
</div>

<div class="card dash-card mb-4">
    <div class="card-header">Novi unos</div>
    <div class="card-body">
        @if(!$team)
            <p class="text-muted mb-3">Za unos u dnevnik potrebno je da budete član tima.</p>
            <a href="{{ route('projects.index') }}" class="btn btn-sm btn-primary">Izaberi projekat</a>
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
                    <textarea id="summary" name="summary" rows="3" class="form-control @error('summary') is-invalid @enderror" required>{{ old('summary') }}</textarea>
                    @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="learned" class="form-label">Šta je naučeno</label>
                    <textarea id="learned" name="learned" rows="3" class="form-control @error('learned') is-invalid @enderror" required>{{ old('learned') }}</textarea>
                    @error('learned')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <button class="btn btn-primary">Sačuvaj unos</button>
                </div>
            </form>
        @endif
    </div>
</div>

<div class="card dash-card mb-3">
    <div class="card-header">Evidencija unosa</div>
    <div class="table-responsive">
        <table class="table dash-table align-middle">
            <thead>
                <tr>
                    <th>Datum</th>
                    <th>Sati</th>
                    <th>Tim</th>
                    <th>Opis</th>
                    <th>Naučeno</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="text-nowrap">{{ $log->log_date->format('d.m.Y.') }}</td>
                        <td class="text-nowrap"><span class="badge dash-badge-hours">{{ $log->hours }} h</span></td>
                        <td class="text-nowrap">{{ $log->team?->name ?? '—' }}</td>
                        <td>{{ $log->summary }}</td>
                        <td>{{ $log->learned }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Nema unosa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $logs->links('pagination::bootstrap-5') }}
@endsection