@extends('layouts.app')

@section('title', 'Prisustvo')

@section('content')
@include('student._checkin')
<div class="card app-card mb-4">
    <div class="card-body">
        <p class="h4 app-page-title mb-0">Prisutni ste na {{ $presentCount }} od {{ $totalCount }} termina</p>
    </div>
</div>

<div class="card app-card">
    <div class="table-responsive">
        <table class="table app-table align-middle">
            <thead>
                <tr>
                    <th>Naziv</th>
                    <th>Početak</th>
                    <th>Kraj</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($meetings as $meeting)
                    <tr>
                        <td>{{ $meeting->title }}</td>
                        <td class="text-nowrap">{{ $meeting->starts_at->format('d.m.Y. H:i') }}</td>
                        <td class="text-nowrap">{{ $meeting->ends_at->format('d.m.Y. H:i') }}</td>
                        <td>
                            @if($attendedIds->contains($meeting->id))
                                <span class="badge app-badge-present">Prisutan</span>
                            @elseif($meeting->hasEnded())
                                <span class="badge app-badge-absent">Odsutan</span>
                            @else
                                <span class="badge app-badge-upcoming">Predstoji</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Nema termina.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
