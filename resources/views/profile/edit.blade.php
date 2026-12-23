@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="app-page-head">
            <h1 class="h3 app-page-title">{{ $user->hasCompletedProfile() ? 'Profil' : 'Dovršite profil' }}</h1>
        </div>
        @unless($user->hasCompletedProfile())
            <p class="text-muted mb-4">Pre nastavka unesite podatke koji se koriste u dnevniku stručne prakse.</p>
        @endunless

        <div class="card app-card mb-3">
            <div class="card-body d-flex align-items-center gap-3">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="" width="56" height="56" class="rounded-circle">
                @endif
                <div>
                    <div class="fw-semibold">{{ $user->name }}</div>
                    <div class="small text-muted">
                        <a href="https://github.com/{{ $user->github_username }}" target="_blank" rel="noopener">{{ $user->github_username }}</a>
                        · {{ $user->roleLabel() }}
                    </div>
                    <div class="small text-muted">Ime, GitHub nalog i uloga se preuzimaju sa GitHub-a i ne menjaju se ovde.</div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="card app-card card-body">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name_cyrillic" class="form-label">Ime i prezime (ćirilicom)</label>
                <input type="text" id="name_cyrillic" name="name_cyrillic" value="{{ old('name_cyrillic', $suggestedName) }}" placeholder="Петар Петровић" class="form-control @error('name_cyrillic') is-invalid @enderror" required autofocus>
                @error('name_cyrillic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($suggestedName && !$user->name_cyrillic)
                    <div class="form-text">Ovo je predlog na osnovu GitHub imena. Proverite slova (č, ć, đ, dž) i ispravite ako treba.</div>
                @endif
            </div>

            @if($user->isStudent())
                <div class="mb-3">
                    <label for="index_number" class="form-label">Broj indeksa</label>
                    <input type="text" id="index_number" name="index_number" value="{{ old('index_number', $user->index_number) }}" class="form-control @error('index_number') is-invalid @enderror" required>
                    @error('index_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endif

            <div class="mb-3">
                <label for="email" class="form-label">E-adresa</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Vidi je mentor, a koristiće se i za obaveštenja.</div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn app-btn btn-primary">Sačuvaj</button>
                @if($user->hasCompletedProfile())
                    <a href="{{ route('home') }}" class="btn app-btn btn-outline-secondary">Nazad</a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection