@extends('layouts.app')

@section('title', 'Dnevnici prakse')

@section('content')
<div class="app-page-head">
    <h1 class="h3 app-page-title">Dnevnici prakse</h1>
    <span class="text-muted small">Završeno: {{ $completedCount }} / {{ $students->count() }}</span>
</div>

<div class="card app-card">
    <div class="table-responsive">
        <table class="table app-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Ime i prezime</th>
                    <th>GitHub nalog</th>
                    <th>Projekat</th>
                    <th>Dnevnik</th>
                    <th>E-adresa</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    @php
                        $project = $student->teams->sortByDesc('pivot.joined_at')->first()?->project;
                        $done = $student->internship_logs_count >= $requiredDays;
                    @endphp
                    <tr>
                        <td>{{ $student->displayName() }}</td>
                        <td>{{ $student->github_username }}</td>
                        <td>
                            @if($project)
                                <a href="{{ route('projects.show', $project) }}" class="text-decoration-none">{{ $project->title }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <span class="badge {{ $done ? 'text-bg-success' : 'text-bg-warning' }}">{{ $done ? 'Završen' : 'U toku' }}</span>
                            <span class="small text-muted ms-1">{{ $student->internship_logs_count }}/{{ $requiredDays }}</span>
                        </td>
                        <td>
                            @if($student->email)
                                <a href="mailto:{{ $student->email }}" class="text-decoration-none">{{ $student->email }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if($student->internship_logs_count > 0)
                                <a href="{{ route('pdf.student', $student) }}" target="_blank" rel="noopener" class="btn btn-sm app-btn btn-outline-secondary">Izvezi PDF</a>
                            @else
                                <button type="button" class="btn btn-sm app-btn btn-outline-secondary" disabled>Izvezi PDF</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Nema studenata.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection