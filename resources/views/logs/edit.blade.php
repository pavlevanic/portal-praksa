@extends('layouts.app')

@section('title', 'Izmena unosa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="app-page-head">
            <h1 class="h3 app-page-title">Izmena unosa</h1>
        </div>

        <div class="card app-card">
            <div class="card-body">
                <form method="POST" action="{{ route('logs.update', $log) }}" class="row g-3">
                    @csrf
                    @method('PUT')
                    <div class="col-md-3">
                        <label for="log_date" class="form-label">Datum</label>
                        <input type="date" id="log_date" name="log_date" value="{{ old('log_date', $log->log_date->toDateString()) }}" class="form-control @error('log_date') is-invalid @enderror" required>
                        @error('log_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="hours" class="form-label">Broj sati</label>
                        <input type="number" step="0.5" min="0.5" max="12" id="hours" name="hours" value="{{ old('hours', $log->hours) }}" class="form-control @error('hours') is-invalid @enderror" required>
                        @error('hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="summary" class="form-label">Opis aktivnosti</label>
                        <textarea id="summary" name="summary" rows="4" class="form-control @error('summary') is-invalid @enderror" required>{{ old('summary', $log->summary) }}</textarea>
                        @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @include('logs._cyrillic-tools', ['target' => 'summary'])
                    </div>
                    <div class="col-12">
                        <label for="learned" class="form-label">Šta je naučeno (opciono)</label>
                        <textarea id="learned" name="learned" rows="3" class="form-control @error('learned') is-invalid @enderror">{{ old('learned', $log->learned) }}</textarea>
                        @error('learned')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @include('logs._cyrillic-tools', ['target' => 'learned'])
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button class="btn app-btn btn-primary">Sačuvaj</button>
                        <a href="{{ route('logs.index') }}" class="btn app-btn btn-outline-secondary">Otkaži</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@include('logs._cyrillic-script')
@endsection