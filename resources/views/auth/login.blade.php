@extends('layouts.app')

@section('title', 'Prijava')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4 text-center">
                <h1 class="h4 mb-3">Prijava</h1>
                <p class="text-muted">Prijavite se putem GitHub naloga.</p>
                <a href="{{ route('auth.github.redirect') }}" class="btn btn-dark w-100">Prijavi se preko GitHub-a</a>

                @if(app()->environment('local') && !empty($devUsers) && count($devUsers))
                    <hr>
                    <p class="small text-muted mb-2">Razvojna prijava</p>
                    <div class="d-grid gap-2">
                        @foreach($devUsers as $devUser)
                            <form method="POST" action="{{ route('auth.dev.login', $devUser) }}">
                                @csrf
                                <button class="btn w-100 {{ $devUser->isMentor() ? 'btn-outline-secondary' : 'btn-outline-primary' }}">
                                    {{ $devUser->roleLabel() }}: {{ $devUser->name }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection