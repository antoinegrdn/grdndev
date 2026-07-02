@php
    $uid = $task?->id ?? 'new';
@endphp

<div class="row g-3">
    {{-- Titre --}}
    <div class="col-12">
        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control"
               value="{{ old('title', $task?->title) }}" required
               placeholder="{{ ($task?->type ?? $taskType) === 'enfant' ? 'Ex: Exercice 12 p.45' : 'Ex: Faire la vaisselle' }}">
    </div>

    {{-- Type + Priorité --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">Type</label>
        <select name="type" class="form-select">
            <option value="adulte" @selected(($task?->type ?? $taskType) === 'adulte')>🏠 Commune</option>
            <option value="enfant" @selected(($task?->type ?? $taskType) === 'enfant')>📚 Enfant (devoir)</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Priorité</label>
        <select name="priority" class="form-select">
            <option value="low"    @selected(old('priority', $task?->priority) === 'low')>🟢 Faible</option>
            <option value="medium" @selected(old('priority', $task?->priority ?? 'medium') === 'medium')>🟡 Normal</option>
            <option value="high"   @selected(old('priority', $task?->priority) === 'high')>🔴 Urgent</option>
        </select>
    </div>

    {{-- Statut (édition uniquement) --}}
    @if($task)
    <div class="col-md-6">
        <label class="form-label fw-semibold">Statut</label>
        <select name="status" class="form-select">
            <option value="pending"     @selected($task->status === 'pending')>⬜ À faire</option>
            <option value="in_progress" @selected($task->status === 'in_progress')>🟡 En cours</option>
            <option value="done"        @selected($task->status === 'done')>✅ Terminé</option>
        </select>
    </div>
    @endif

    {{-- Matière + Assigné --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">Matière / Sujet</label>
        <input type="text" name="subject" class="form-control"
               value="{{ old('subject', $task?->subject) }}"
               placeholder="Ex: Maths, Ménage...">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Assigné à</label>
        <select name="assigned_to" class="form-select">
            <option value="">— Personne —</option>
            @foreach($members as $member)
            <option value="{{ $member->id }}" @selected(old('assigned_to', $task?->assigned_to) == $member->id)>
                {{ $member->name }} ({{ ['parent'=>'Parent','child'=>'Enfant','guest'=>'Invité'][$member->pivot->role] ?? ucfirst($member->pivot->role) }})
            </option>
            @endforeach
        </select>
    </div>

    {{-- Date + Heure --}}
    <div class="col-md-7">
        <label class="form-label fw-semibold">
            <i class="bi bi-calendar-event me-1"></i>Date d'échéance
        </label>
        <input type="date" name="due_date" class="form-control"
               value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-5">
        <label class="form-label fw-semibold">
            <i class="bi bi-clock me-1"></i>Heure
        </label>
        <input type="time" name="due_time" class="form-control"
               value="{{ old('due_time', $task?->due_time ? substr($task->due_time, 0, 5) : '') }}"
               placeholder="20:00">
        <div class="form-text">Ex : 20:00 pour "vaisselle à 20h"</div>
    </div>

    {{-- Durée (XP) + Points --}}
    <div class="col-md-7">
        <label class="form-label fw-semibold">
            ⏱ Durée estimée <small class="text-muted">(minutes)</small>
        </label>
        <input type="number" name="duration_minutes" class="form-control" min="1" max="1440"
               value="{{ old('duration_minutes', $task?->duration_minutes) }}"
               placeholder="Ex : 60">
    </div>
    <div class="col-md-5">
        <label class="form-label fw-semibold">
            Points <i class="bi bi-star-fill text-warning ms-1" style="font-size:.85rem"></i>
        </label>
        <input type="number" name="points" class="form-control" min="0" max="1000"
               value="{{ old('points', $task?->points ?? 0) }}">
        <div class="form-text">Points crédités au membre qui complète la tâche</div>
    </div>

    {{-- Description --}}
    <div class="col-12">
        <label class="form-label fw-semibold">Description / Consignes</label>
        <textarea name="description" class="form-control" rows="2"
                  placeholder="Détails, consignes, page...">{{ old('description', $task?->description) }}</textarea>
    </div>

    {{-- ───── Options avancées ───── --}}
    <div class="col-12">
        <div class="border rounded-3 p-3 bg-light">
            <div class="fw-semibold small mb-3 text-muted text-uppercase" style="letter-spacing:.5px">
                <i class="bi bi-gear me-1"></i>Options avancées
            </div>

            {{-- Checklist journalière --}}
            <div class="form-check mb-2">
                <input type="checkbox" name="is_daily" class="form-check-input"
                       id="is_daily_{{ $uid }}" value="1"
                       @checked(old('is_daily', $task?->is_daily))>
                <label class="form-check-label" for="is_daily_{{ $uid }}">
                    🔄 <strong>Checklist journalière</strong>
                    <span class="text-muted small">— se remet à "À faire" chaque matin</span>
                </label>
            </div>

            {{-- Récurrence --}}
            <div class="form-check mb-2">
                <input type="checkbox" name="is_recurring" class="form-check-input"
                       id="is_recurring_{{ $uid }}" value="1"
                       @checked(old('is_recurring', $task?->is_recurring))
                       onchange="toggleRecurring_{{ $uid }}(this.checked)">
                <label class="form-check-label" for="is_recurring_{{ $uid }}">
                    🔁 <strong>Tâche récurrente</strong>
                    <span class="text-muted small">— recrée automatiquement après complétion</span>
                </label>
            </div>

            {{-- Options récurrence --}}
            <div id="recurring_panel_{{ $uid }}"
                 style="display:{{ old('is_recurring', $task?->is_recurring) ? 'block' : 'none' }}"
                 class="mt-2 ms-4 p-3 bg-white border rounded-3">

                <div class="row g-2 align-items-end">
                    <div class="col-auto">
                        <label class="form-label fw-semibold small mb-1">Répéter tous les</label>
                        <input type="number" name="recurring_interval" min="1" max="365"
                               class="form-control form-control-sm text-center"
                               style="width:70px"
                               value="{{ old('recurring_interval', $task?->recurring_interval ?? 1) }}">
                    </div>
                    <div class="col-auto">
                        <select name="recurring_frequency" class="form-select form-select-sm">
                            <option value="daily"   @selected(old('recurring_frequency', $task?->recurring_frequency) === 'daily')>Jour(s)</option>
                            <option value="weekly"  @selected(old('recurring_frequency', $task?->recurring_frequency ?? 'weekly') === 'weekly')>Semaine(s)</option>
                            <option value="monthly" @selected(old('recurring_frequency', $task?->recurring_frequency) === 'monthly')>Mois</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-info py-2 mb-0 small" id="recurring_preview_{{ $uid }}"></div>
                    </div>
                </div>

                {{-- Exemples rapides --}}
                <div class="mt-2">
                    <div class="text-muted small mb-1">Raccourcis :</div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach([
                            ['label'=>'Chaque jour',       'interval'=>1, 'freq'=>'daily'],
                            ['label'=>'Tous les 2 jours',  'interval'=>2, 'freq'=>'daily'],
                            ['label'=>'Chaque semaine',    'interval'=>1, 'freq'=>'weekly'],
                            ['label'=>'Toutes les 2 sem.', 'interval'=>2, 'freq'=>'weekly'],
                            ['label'=>'Chaque mois',       'interval'=>1, 'freq'=>'monthly'],
                        ] as $preset)
                        <button type="button"
                            class="btn btn-xs btn-outline-secondary preset-btn"
                            style="font-size:.75rem;padding:.2rem .5rem"
                            data-interval="{{ $preset['interval'] }}"
                            data-freq="{{ $preset['freq'] }}"
                            data-uid="{{ $uid }}">
                            {{ $preset['label'] }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sous-tâches (création uniquement) --}}
    @if(!$task)
    <div class="col-12">
        <label class="form-label fw-semibold">
            Sous-tâches <small class="text-muted">(optionnel)</small>
        </label>
        <div id="subtasks-list-{{ $uid }}">
            <div class="input-group input-group-sm mb-1">
                <input type="text" name="subtasks[]" class="form-control" placeholder="Ex: Débarrasser la table">
                <button type="button" class="btn btn-outline-secondary"
                        onclick="this.closest('.input-group').remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary mt-1"
                onclick="addSubtask('{{ $uid }}')">
            <i class="bi bi-plus me-1"></i>Ajouter une sous-tâche
        </button>
    </div>
    @endif
</div>

<script>
function toggleRecurring_{{ $uid }}(show) {
    document.getElementById('recurring_panel_{{ $uid }}').style.display = show ? 'block' : 'none';
    if (show) updatePreview_{{ $uid }}();
}

function updatePreview_{{ $uid }}() {
    const panel    = document.getElementById('recurring_panel_{{ $uid }}');
    const interval = panel.querySelector('[name="recurring_interval"]').value;
    const freq     = panel.querySelector('[name="recurring_frequency"]').value;
    const labels   = { daily: 'jour(s)', weekly: 'semaine(s)', monthly: 'mois' };
    const preview  = document.getElementById('recurring_preview_{{ $uid }}');
    if (preview) {
        preview.textContent = `🔁 La tâche sera recrée tous les ${interval} ${labels[freq]} après complétion.`;
    }
}

// Raccourcis
document.querySelectorAll('.preset-btn[data-uid="{{ $uid }}"]').forEach(btn => {
    btn.addEventListener('click', function() {
        const panel = document.getElementById('recurring_panel_{{ $uid }}');
        panel.querySelector('[name="recurring_interval"]').value  = this.dataset.interval;
        panel.querySelector('[name="recurring_frequency"]').value = this.dataset.freq;
        updatePreview_{{ $uid }}();
    });
});

// Live preview sur changement
document.getElementById('recurring_panel_{{ $uid }}')
    ?.querySelectorAll('input, select')
    .forEach(el => el.addEventListener('change', updatePreview_{{ $uid }}));

// Init preview
if ({{ old('is_recurring', $task?->is_recurring ?? false) ? 'true' : 'false' }}) {
    updatePreview_{{ $uid }}();
}

function addSubtask(uid) {
    const list = document.getElementById('subtasks-list-' + uid);
    const div  = document.createElement('div');
    div.className = 'input-group input-group-sm mb-1';
    div.innerHTML = '<input type="text" name="subtasks[]" class="form-control" placeholder="Sous-tâche...">' +
        '<button type="button" class="btn btn-outline-secondary" onclick="this.closest(\'.input-group\').remove()"><i class="bi bi-x"></i></button>';
    list.appendChild(div);
    div.querySelector('input').focus();
}
</script>
