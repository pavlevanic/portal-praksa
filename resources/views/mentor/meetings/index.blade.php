@extends('layouts.app')

@section('title', 'Termini')

@section('content')
<div class="app-page-head">
    <h1 class="h3 app-page-title">Termini</h1>
    <a href="{{ route('mentor.meetings.create') }}" class="btn app-btn btn-primary">Novi termin</a>
</div>

<div class="card app-card">
    <div class="table-responsive">
        <table class="table app-table align-middle">
            <thead>
                <tr>
                    <th>Naziv</th>
                    <th>Početak</th>
                    <th>Kraj</th>
                    <th>Prisutno</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($meetings as $meeting)
                    <tr>
                        <td>{{ $meeting->title }}</td>
                        <td class="text-nowrap">{{ $meeting->starts_at->format('d.m.Y. H:i') }}</td>
                        <td class="text-nowrap">{{ $meeting->ends_at->format('d.m.Y. H:i') }}</td>
                        <td class="text-nowrap">{{ $meeting->attendances_count }}/{{ $studentCount }} studenata</td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('mentor.meetings.attendance.edit', $meeting) }}" class="btn btn-sm app-btn btn-primary">Prisustvo</a>
                                <a href="{{ route('mentor.meetings.edit', $meeting) }}" class="btn btn-sm app-btn btn-outline-secondary">Izmeni</a>
                                <form method="POST" action="{{ route('mentor.meetings.destroy', $meeting) }}" onsubmit="return confirm('Obrisati termin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm app-btn btn-outline-danger">Obriši</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Nema termina.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
