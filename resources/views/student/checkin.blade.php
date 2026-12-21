@extends('layouts.app')

@section('title', 'Prijava na termin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card app-card">
            <div class="card-body text-center p-4">
                <h1 class="h4 app-page-title mb-3">Prijava na termin</h1>
                <p class="mb-1 fw-semibold">{{ $meeting->title }}</p>
                <p class="text-muted small mb-4">{{ $meeting->starts_at->format('d.m.Y. H:i') }} – {{ $meeting->ends_at->format('H:i') }}</p>
                <form method="POST" action="{{ route('student.checkin.store') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <button class="btn app-btn btn-primary w-100">Potvrdi prisustvo</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection