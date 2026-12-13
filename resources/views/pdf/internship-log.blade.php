@php
    $practice = config('portal.practice');
    $logoPath = public_path('images/pmf-logo.png');
    $startDate = $logs->first()?->log_date;
    $serif = ($engine ?? null) === 'dompdf'
        ? "'DejaVu Serif', serif"
        : "'Times New Roman', 'Liberation Serif', 'DejaVu Serif', serif";
@endphp
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Дневник стручне праксе</title>
    <style>
         @page { size: 612pt 792pt; margin: 67.5pt 55pt 63pt 49pt; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0 17pt 0 23pt; font-family: {!! $serif !!}; font-size: 12pt; line-height: 1.15; color: #000; }
        table { border-collapse: collapse; }
        .head { width: 508pt; margin: 12.1pt 0 0 -23pt; table-layout: fixed; }
        .head td { border: .5pt solid #000; height: 105.5pt; padding: .65pt 5.4pt; }
        .head .logo { width: 112.5pt; text-align: right; vertical-align: top; }
        .head .logo img { width: 103.5pt; height: 104.2pt; }
        .head .title { text-align: center; vertical-align: middle; font-weight: bold; }
        .head .l1 { font-size: 14pt; margin-bottom: 6pt; }
        .head .l2 { font-size: 16pt; }
        .years { width: 468pt; table-layout: fixed; margin-top: 26.9pt; margin-bottom: 13.8pt; }
        .years td { padding: 0; }
        .years td.left { width: 288pt; }
        .info { margin-bottom: 48.7pt; }
        .day-title { font-weight: bold; line-height: 13.8pt; margin: 0 0 7.1pt; padding-left: 36pt; page-break-after: avoid; }
        .day-title .num { display: inline-block; width: 18pt; margin-left: -18pt; }
        .day-text { margin: 0 0 6pt; text-align: justify; }
        .notes { margin-top: 39.2pt; }
        .notes .label { text-align: center; padding-left: 34.8pt; margin-bottom: 9pt; page-break-after: avoid; }
        .notes .rule { height: 13.8pt; border-bottom: .6pt solid #000; }
        .notes .rule.short { width: 216pt; }
        .sig-block { page-break-inside: avoid; }
        .submitter { margin: 55.9pt 0 13.1pt 285.5pt; }
        .sign { width: 468pt; table-layout: fixed; }
        .sign td { padding: 0; vertical-align: top; }
        .sig-rule { width: 120pt; height: 13.8pt; border-bottom: .6pt solid #000; margin-bottom: .55pt; }
        .sign .l .sig-rule { margin-left: 12pt; }
        .sign .r .sig-rule, .sign .r .role { margin-left: 8.1pt; }
    </style>
</head>
<body>
    <table class="head">
        <tr>
            <td class="logo">
                @if(is_file($logoPath))
                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logoPath)) }}" alt="">
                @endif
            </td>
            <td class="title">
                <div class="l1">Природно-математички факултет Косовска Митровица</div>
                <div class="l2">ДНЕВНИК&nbsp; СТРУЧНЕ<br>ПРАКСЕ</div>
            </td>
        </tr>
    </table>

    <table class="years">
        <tr>
            <td class="left">Година студија {{ $practice['study_year'] }}</td>
            <td>Школска година: {{ $practice['school_year'] }}</td>
        </tr>
    </table>

    <div class="info">
        <div>Име и презиме студента: {{ $student->displayName() }}</div>
        <div>Број индекса: {{ $student->index_number }}</div>
        <div>Студијски програм: {{ $practice['study_program'] }}</div>
        <div>Датум почетка обављања стручне праксе: {{ $startDate?->format('d.m.Y.') }}</div>
        <div>Центар за практично образовање: {{ $practice['center'] }}</div>
        <div>Руководилац стручне праксе: {{ $practice['supervisor'] }}</div>
        <div>Ментор праксе: {{ $practice['mentor'] }}</div>
    </div>

    @forelse($logs as $log)
        <div class="day-title"><span class="num">{{ $loop->iteration }}.</span>ДАН {{ $practice['center_short'] }}</div>
        <p class="day-text">{{ trim($log->summary.' '.$log->learned) }}</p>
    @empty
        <p class="day-text">Нема уноса.</p>
    @endforelse

    <div class="notes">
        <div class="label">НАПОМЕНА:</div>
        @for($i = 0; $i < 22; $i++)<div class="rule"></div>@endfor
        <div class="rule short"></div>

        <div class="sig-block">
            <div class="submitter">Потпис подносиоца напомене</div>
            <table class="sign">
                <tr>
                    <td class="l" style="width: 282.7pt;">
                        <div class="sig-rule"></div>
                        <div>Руководилац стручне праксе</div>
                        <div>({{ $practice['supervisor'] }}, директор)</div>
                    </td>
                    <td class="r">
                        <div class="sig-rule"></div>
                        <div class="role">Ментор стручне праксе</div>
                        <div>({{ $practice['mentor'] }})</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>