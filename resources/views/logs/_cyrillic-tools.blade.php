<div class="d-flex flex-wrap align-items-center gap-2 mt-2">
    <button type="button" class="btn btn-sm app-btn btn-outline-secondary" data-cyrillic-target="{{ $target }}">Pretvori u ćirilicu</button>
    <span class="form-text m-0">Preporuka: kucajte na srpskoj ćiriličnoj tastaturi (Win + Shift).</span>
</div>
<div class="alert alert-warning app-alert py-2 mt-2 mb-0 d-none" data-cyrillic-warning="{{ $target }}">
    Tekst izgleda kao da je pisan bez č, ć, š, ž, đ. Prevod može biti netačan, pa ga proverite.
</div>