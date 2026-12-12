@php
    $extra = old('extra', $project->extra ?? []);
    $hasTeam = $project->exists && $project->team;
@endphp

<form method="POST" action="{{ $action }}" class="card card-body app-card">
    @csrf
    @if($project->exists) @method('PUT') @endif

    <div class="mb-3">
        <label for="title" class="form-label">Naziv projekta</label>
        <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Opis</label>
        <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $project->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <label for="max_team_size" class="form-label">Maksimalan broj članova tima</label>
            <input type="number" min="1" max="10" id="max_team_size" name="max_team_size" value="{{ old('max_team_size', $project->max_team_size) }}" class="form-control @error('max_team_size') is-invalid @enderror" required>
            @error('max_team_size')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label for="difficulty" class="form-label">Težina</label>
            <select id="difficulty" name="difficulty" class="form-select @error('difficulty') is-invalid @enderror">
                <option value="">— nije navedeno —</option>
                @foreach(\App\Models\Project::DIFFICULTIES as $level)
                    <option value="{{ $level }}" @selected(old('difficulty', $project->difficulty) === $level)>{{ $level }}</option>
                @endforeach
            </select>
            @error('difficulty')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label for="stack" class="form-label">Stack</label>
            <input type="text" id="stack" name="stack" value="{{ old('stack', $project->stack) }}" placeholder="Laravel + MySQL + Vue/React" class="form-control @error('stack') is-invalid @enderror">
            @error('stack')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="mvp" class="form-label">MVP <span class="text-muted small">(jedna stavka po redu)</span></label>
        <textarea id="mvp" name="mvp" rows="5" class="form-control @error('mvp') is-invalid @enderror">{{ old('mvp', $project->mvp) }}</textarea>
        @error('mvp')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="bonus" class="form-label">Bonus <span class="text-muted small">(jedna stavka po redu)</span></label>
        <textarea id="bonus" name="bonus" rows="4" class="form-control @error('bonus') is-invalid @enderror">{{ old('bonus', $project->bonus) }}</textarea>
        @error('bonus')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Dodatne informacije <span class="text-muted small">(jos stavki)</span></label>
        <div id="extra-rows" class="d-grid gap-2 mb-2">
            @foreach($extra as $i => $row)
                <div class="row g-2 extra-row">
                    <div class="col-md-4"><input type="text" name="extra[{{ $i }}][label]" value="{{ $row['label'] ?? '' }}" placeholder="Naziv" class="form-control"></div>
                    <div class="col-md-7"><input type="text" name="extra[{{ $i }}][value]" value="{{ $row['value'] ?? '' }}" placeholder="Vrednost" class="form-control"></div>
                    <div class="col-md-1 d-grid"><button type="button" class="btn app-btn btn-outline-danger remove-extra">&times;</button></div>
                </div>
            @endforeach
        </div>
        <button type="button" id="add-extra" class="btn btn-sm app-btn btn-outline-secondary">Dodaj stavku</button>
        @error('extra')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    @if($project->exists)
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            @if($hasTeam)
                <input type="text" class="form-control" value="{{ $project->statusLabel() }}" disabled>
                <div class="form-text">Projekat ima tim, pa se status ne menja.</div>
            @else
                <select id="status" name="status" class="form-select">
                    <option value="available" @selected(old('status', $project->status) === 'available')>Slobodan</option>
                    <option value="archived" @selected(old('status', $project->status) === 'archived')>Arhiviran</option>
                </select>
            @endif
        </div>
    @endif

    <div class="d-flex flex-wrap gap-2">
        <button class="btn app-btn btn-primary">Sačuvaj</button>
        <a href="{{ $project->exists ? route('projects.show', $project) : route('projects.index') }}" class="btn app-btn btn-outline-secondary">Otkaži</a>
    </div>
</form>

<script>
(() => {
    const rows = document.getElementById('extra-rows');
    let next = Date.now();

    document.getElementById('add-extra').addEventListener('click', () => {
        const i = next++;
        rows.insertAdjacentHTML('beforeend',
            `<div class="row g-2 extra-row">
                <div class="col-md-4"><input type="text" name="extra[${i}][label]" placeholder="Naziv" class="form-control"></div>
                <div class="col-md-7"><input type="text" name="extra[${i}][value]" placeholder="Vrednost" class="form-control"></div>
                <div class="col-md-1 d-grid"><button type="button" class="btn app-btn btn-outline-danger remove-extra">&times;</button></div>
            </div>`);
    });

    rows.addEventListener('click', (e) => {
        const btn = e.target.closest('.remove-extra');
        if (btn) btn.closest('.extra-row').remove();
    });
})();
</script>