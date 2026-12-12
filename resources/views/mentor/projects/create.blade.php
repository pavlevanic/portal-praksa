@extends('layouts.app')

@section('title', 'Novi projekat')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4 app-page-title">Novi projekat</h1>
        @include('mentor.projects.form', ['action' => route('mentor.projects.store')])
    </div>
</div>
@endsection