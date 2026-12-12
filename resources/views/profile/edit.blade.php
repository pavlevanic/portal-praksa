@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <h1 class="h3 mb-2 app-page-title">{{ $user->hasCompletedProfile() ? 'Profil' : 'Dovršite profil' }}</h1>
        @unless($user->hasCompletedProfile())
            <p class="text-muted mb-4">Pre nastavka unesite podatke koji se koriste u dnevniku stručne prakse.</p>
        @endunless

        <form method="POST" action="{{ route('profile.update') }}" class="card card-body app-card">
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

            @if($user->email === null)
                <div class="mb-3">
                    <label for="email" class="form-label">E-adresa</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">GitHub nalog nije otkrio e-adresu, pa je unesite ručno.</div>
                </div>
            @else
                <div class="mb-3">
                    <label class="form-label">E-adresa</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2">
                <button class="btn app-btn btn-primary">Sačuvaj</button>
                @if($user->hasCompletedProfile())
                    <a href="{{ route('home') }}" class="btn app-btn btn-outline-secondary">Otkaži</a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
