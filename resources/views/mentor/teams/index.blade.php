@extends('layouts.app')

@section('title', 'Timovi')

@section('content')
<h1 class="h3 mb-4">Timovi</h1>

<div class="table-responsive">
    <table class="table table-striped bg-white align-middle">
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
                            <div>
                                {{ $member->name }}
                                @if($member->isStudent())
                                    <a href="{{ route('pdf.student', $member) }}" target="_blank" class="btn btn-sm btn-outline-secondary ms-1 py-0">PDF</a>
                                @endif
                            </div>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Nema timova.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection