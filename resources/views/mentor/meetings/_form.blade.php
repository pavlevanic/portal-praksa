<form method="POST" action="{{ $action }}" class="card card-body app-card">
    @csrf
    @if($meeting->exists) @method('PUT') @endif

    <div class="mb-3">
        <label for="title" class="form-label">Naziv</label>
        <input type="text" id="title" name="title" value="{{ old('title', $meeting->title) }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="starts_at" class="form-label">Početak</label>
        <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $meeting->starts_at?->format('Y-m-d\TH:i')) }}" class="form-control @error('starts_at') is-invalid @enderror" required>
        @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="ends_at" class="form-label">Kraj</label>
        <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $meeting->ends_at?->format('Y-m-d\TH:i')) }}" class="form-control @error('ends_at') is-invalid @enderror" required>
        @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button class="btn app-btn btn-primary">Sačuvaj</button>
        <a href="{{ route('mentor.meetings.index') }}" class="btn app-btn btn-outline-secondary">Otkaži</a>
    </div>
</form>
