@extends('layouts.app')

@section('title', 'Dnevnici prakse')

@section('content')
<h1 class="h3 mb-4">Dnevnici prakse</h1>

<div class="table-responsive">
    <table class="table table-striped bg-white align-middle">
        <thead>
            <tr>
                <th>Datum</th>
                <th>Student</th>
                <th>Tim / projekat</th>
                <th>Sati</th>
                <th>Opis</th>
                <th>Naučeno</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ $log->log_date->format('d.m.Y.') }}</td>
                    <td>{{ $log->user->name }}</td>
                    <td>{{ $log->team?->name }}<div class="small text-muted">{{ $log->team?->project?->title }}</div></td>
                    <td>{{ $log->hours }}</td>
                    <td>{{ $log->summary }}</td>
                    <td>{{ $log->learned }}</td>
                    <td><a href="{{ route('pdf.student', $log->user) }}" target="_blank" class="btn btn-sm btn-outline-secondary">PDF</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Nema unosa.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $logs->links('pagination::bootstrap-5') }}
@endsection