@extends('layouts.app')

@section('title', 'Novi termin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4 app-page-title">Novi termin</h1>
        @include('mentor.meetings._form', ['action' => route('mentor.meetings.store')])
    </div>
</div>
@endsection
