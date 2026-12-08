<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Dnevnik stručne prakse</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .meta { margin-bottom: 16px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #eee; }
        .total { margin-top: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Dnevnik stručne prakse</h1>
    <div class="meta">
        <div>Student: {{ $student->name }}</div>
        @if($team)
            <div>Tim: {{ $team->name }}</div>
        @endif
        @if($project)
            <div>Projekat: {{ $project->title }}</div>
            @if($project->mentor)
                <div>Mentor: {{ $project->mentor->name }}</div>
            @endif
        @endif
        <div>Datum izveštaja: {{ now()->format('d.m.Y.') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 14%">Datum</th>
                <th style="width: 8%">Sati</th>
                <th>Opis aktivnosti</th>
                <th>Naučeno</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->log_date->format('d.m.Y.') }}</td>
                    <td>{{ $log->hours }}</td>
                    <td>{{ $log->summary }}</td>
                    <td>{{ $log->learned }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Nema unosa.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Ukupno sati: {{ number_format($logs->sum('hours'), 2, ',', '.') }}</div>
</body>
</html>