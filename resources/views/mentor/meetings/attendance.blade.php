@extends('layouts.app')

@section('title', 'Prisustvo')

@section('content')
<div class="mb-4">
    <a href="{{ route('mentor.meetings.index') }}" class="app-back small">&larr; Termini</a>
    <h1 class="h3 mt-1 mb-1 app-page-title">{{ $meeting->title }}</h1>
    <p class="text-muted mb-0">{{ $meeting->starts_at->format('d.m.Y. H:i') }} – {{ $meeting->ends_at->format('d.m.Y. H:i') }}</p>
</div>

@include('mentor.meetings._checkin')

<form method="POST" action="{{ route('mentor.meetings.attendance.update', $meeting) }}" id="attendance-form">
    @csrf
    @method('PUT')

    <div class="card app-card">
        <div class="card-body d-flex flex-wrap gap-2 align-items-center">
            <button type="button" class="btn btn-sm app-btn btn-outline-secondary" id="check-all">Označi sve</button>
            <button type="button" class="btn btn-sm app-btn btn-outline-secondary" id="uncheck-all">Poništi sve</button>
            <span class="ms-md-auto">Prisutno: <strong id="present-count">0</strong></span>
        </div>
        @error('present')<div class="text-danger small px-3 pb-2">{{ $message }}</div>@enderror
        @error('present.*')<div class="text-danger small px-3 pb-2">{{ $message }}</div>@enderror
        <div class="table-responsive">
            <table class="table app-table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ime</th>
                        <th>GitHub</th>
                        <th>Prisutan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        @php $attendance = $attendances->get($student->id); @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->github_username ?: '—' }}</td>
                            <td>
                                <div class="form-check d-flex align-items-center gap-2 mb-0">
                                    <input class="form-check-input mt-0" type="checkbox" name="present[]" value="{{ $student->id }}" id="present-{{ $student->id }}" @checked($attendance)>
                                    <label class="form-check-label" for="present-{{ $student->id }}">Prisutan</label>
                                    @if($attendance)
                                        <span class="badge app-badge-method">{{ $attendance->method === 'qr' ? 'QR' : 'ručno' }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Nema studenata.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <button class="btn app-btn btn-primary">Sačuvaj</button>
        </div>
    </div>
</form>

<script>
(() => {
    const boxes = () => document.querySelectorAll('#attendance-form input[name="present[]"]');
    const counter = document.getElementById('present-count');
    const update = () => { counter.textContent = [...boxes()].filter((box) => box.checked).length; };
    document.getElementById('check-all').addEventListener('click', () => { boxes().forEach((box) => { box.checked = true; }); update(); });
    document.getElementById('uncheck-all').addEventListener('click', () => { boxes().forEach((box) => { box.checked = false; }); update(); });
    document.getElementById('attendance-form').addEventListener('change', update);
    update();
})();
</script>
@endsection
