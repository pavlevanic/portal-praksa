@php($armed = $meeting->isCheckinArmed())

<div class="card app-card mb-4">
    <div class="card-header">Prijava na termin (QR kod)</div>
    <div class="card-body text-center">
        @if($armed)
            <div id="checkin-qr" class="d-inline-block p-3 bg-white rounded"></div>
            <div class="small text-muted mt-3">Ili ukucajte kod:</div>
            <div class="display-5 fw-bold" style="letter-spacing: .15em;">{{ substr($meeting->checkin_code, 0, 3) }} {{ substr($meeting->checkin_code, 3) }}</div>
            <p class="small text-muted">
                @if($meeting->isCheckinOpen())
                    Prijava važi do {{ $meeting->checkin_expires_at->format('H:i') }}.
                @else
                    Prijava počinje u {{ $meeting->starts_at->format('H:i') }}.
                @endif
            </p>
            <form method="POST" action="{{ route('mentor.meetings.checkin.close', $meeting) }}">
                @csrf
                @method('DELETE')
                <button class="btn app-btn btn-outline-danger">Zatvori prijavu</button>
            </form>
        @elseif($meeting->hasEnded())
            <p class="text-muted mb-0">Termin je završen.</p>
        @else
            <p class="text-muted">Prijava je zatvorena. Kad otvorite prijavu, studenti skeniraju QR kod ili ukucaju kod.</p>
            <form method="POST" action="{{ route('mentor.meetings.checkin.open', $meeting) }}">
                @csrf
                <button class="btn app-btn btn-primary">Otvori prijavu</button>
            </form>
        @endif
    </div>
</div>

@if($armed)
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
    (() => {
        new QRCode(document.getElementById('checkin-qr'), {
            text: @json(route('student.checkin.show', $meeting->checkin_token)),
            width: 220,
            height: 220,
            correctLevel: QRCode.CorrectLevel.M,
        });

        const statusUrl = @json(route('mentor.meetings.attendance.status', $meeting));

        setInterval(async () => {
            try {
                const response = await fetch(statusUrl, { headers: { Accept: 'application/json' } });
                if (!response.ok) return;
                const { attendees } = await response.json();
                Object.keys(attendees).forEach((id) => {
                    const box = document.querySelector('input[name="present[]"][value="' + id + '"]');
                    if (box && !box.checked) {
                        box.checked = true;
                        box.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
            } catch (error) {}
        }, 5000);
    })();
    </script>
@endif