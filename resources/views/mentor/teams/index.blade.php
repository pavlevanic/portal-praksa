@extends('layouts.app')

@section('title', 'Timovi')

@section('content')
<h1 class="h3 mb-4 app-page-title">Timovi</h1>

<div class="card app-card">
    <div class="table-responsive">
        <table class="table app-table align-middle">
            <thead>
                <tr>
                    <th>Tim</th>
                    <th>Projekat</th>
                    <th>Repozitorijum</th>
                    <th>Članovi (PDF dnevnika)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teams as $team)
                    <tr>
                        <td>{{ $team->name }}</td>
                        <td>{{ $team->project?->title ?? '—' }}</td>
                        <td>
                            @if($team->github_repo_url)
                                <a href="{{ $team->github_repo_url }}" target="_blank" rel="noopener">GitHub</a>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @foreach($team->members as $member)
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    {{ $member->name }}
                                    @if($member->isStudent())
                                        <a href="{{ route('pdf.student', $member) }}" target="_blank" class="btn btn-sm app-btn btn-outline-secondary">PDF</a>
                                    @endif
                                </div>
                            @endforeach
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Nema timova.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
