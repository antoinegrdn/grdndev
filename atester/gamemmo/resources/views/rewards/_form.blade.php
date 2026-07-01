<div class="mb-3">
    <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control" required
           value="{{ old('title', $reward?->title) }}"
           placeholder="Ex: 1h de jeux vidéo, Pizza du vendredi...">
</div>

<div class="row g-3 mb-3">
    <div class="col-4">
        <label class="form-label fw-semibold">Icône</label>
        <input type="text" name="icon" class="form-control text-center fw-bold"
               style="font-size:1.5rem" maxlength="4"
               value="{{ old('icon', $reward?->icon ?? '🎁') }}"
               placeholder="🎁">
        <div class="form-text">Un emoji</div>
    </div>
    <div class="col-8">
        <label class="form-label fw-semibold">Points requis <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">⭐</span>
            <input type="number" name="points_required" class="form-control" required min="1"
                   value="{{ old('points_required', $reward?->points_required) }}"
                   placeholder="Ex: 50">
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Description <small class="text-muted">(optionnel)</small></label>
    <textarea name="description" class="form-control" rows="2"
              placeholder="Conditions, détails...">{{ old('description', $reward?->description) }}</textarea>
</div>

{{-- Idées de récompenses --}}
<div class="border rounded p-2 bg-light">
    <div class="text-muted small fw-semibold mb-2">💡 Idées de récompenses</div>
    <div class="d-flex flex-wrap gap-1">
        @foreach(['🎮 1h de jeux vidéo','🍕 Pizza du vendredi','🎬 Film au cinéma','🛍️ Shopping','🍦 Glace','🎲 Soirée jeux','📱 Temps d\'écran bonus','🚴 Sortie vélo','🎉 Fête surprise','💰 Argent de poche bonus'] as $idea)
        <button type="button" class="btn btn-xs btn-outline-secondary idea-btn"
                style="font-size:.75rem;padding:.2rem .5rem"
                data-title="{{ $idea }}">
            {{ $idea }}
        </button>
        @endforeach
    </div>
</div>

<script>
document.querySelectorAll('.idea-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const title = this.dataset.title;
        const parts = title.split(' ');
        const emoji = parts[0];
        const text  = parts.slice(1).join(' ');
        this.closest('form').querySelector('[name="title"]').value = text;
        this.closest('form').querySelector('[name="icon"]').value  = emoji;
    });
});
</script>
