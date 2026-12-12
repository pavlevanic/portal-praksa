@extends('layouts.app')

@section('title', 'Izmena projekta')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4 app-page-title">Izmena projekta</h1>
        @include('mentor.projects.form', ['action' => route('mentor.projects.update', $project)])

        @unless($project->team)
            <form method="POST" action="{{ route('mentor.projects.destroy', $project) }}" class="mt-3" onsubmit="return confirm('Obrisati projekat?')">
                @csrf
                @method('DELETE')
                <button class="btn app-btn btn-outline-danger">Obriši projekat</button>
            </form>
        @endunless
    </div>
</div>
@endsection