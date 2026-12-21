<div class="card app-card mb-4">
    <div class="card-header">Prijava na termin</div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <h2 class="h6">Skeniraj QR kod</h2>
                <button type="button" id="scan-start" class="btn app-btn btn-primary">Pokreni kameru</button>
                <button type="button" id="scan-stop" class="btn app-btn btn-outline-secondary d-none">Zaustavi</button>
                <div id="qr-reader" class="mt-3" style="max-width: 320px;"></div>
                <div id="scan-error" class="text-danger small mt-2 d-none"></div>
                <form id="scan-form" method="POST" action="{{ route('student.checkin.store') }}" class="d-none">
                    @csrf
                    <input type="hidden" name="token" id="scan-token">
                </form>
            </div>
            <div class="col-md-6">
                <h2 class="h6">Ili unesite kod sa ekrana</h2>
                <form method="POST" action="{{ route('student.checkin.store') }}" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="code" inputmode="numeric" autocomplete="off" maxlength="7" placeholder="123 456" class="form-control @error('code') is-invalid @enderror" required>
                    <button class="btn app-btn btn-primary">Potvrdi</button>
                </form>
                @error('code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(() => {
    const startButton = document.getElementById('scan-start');
    const stopButton = document.getElementById('scan-stop');
    const errorBox = document.getElementById('scan-error');
    const form = document.getElementById('scan-form');
    const tokenInput = document.getElementById('scan-token');
    let scanner = null;

    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    };

    const stop = async () => {
        if (scanner) {
            try { await scanner.stop(); scanner.clear(); } catch (error) {}
            scanner = null;
        }
        startButton.classList.remove('d-none');
        stopButton.classList.add('d-none');
    };

    startButton.addEventListener('click', async () => {
        errorBox.classList.add('d-none');
        scanner = new Html5Qrcode('qr-reader');

        try {
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 240, height: 240 } },
                async (text) => {
                    const match = text.match(/\/prisustvo\/([A-Za-z0-9]{48})/);
                    if (!match) {
                        showError('QR kod nije prepoznat.');
                        return;
                    }
                    tokenInput.value = match[1];
                    await stop();
                    form.submit();
                },
                () => {}
            );
            startButton.classList.add('d-none');
            stopButton.classList.remove('d-none');
        } catch (error) {
            scanner = null;
            showError('Kamera nije dostupna. Dozvolite pristup kameri (potreban je https ili localhost) ili unesite kod ručno.');
        }
    });

    stopButton.addEventListener('click', stop);
})();
</script>