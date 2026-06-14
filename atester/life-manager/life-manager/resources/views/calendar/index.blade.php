@extends('layouts.app')
@section('title', 'Calendrier')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css">
<style>
.fc .fc-button-primary { background: #4f46e5; border-color: #4f46e5; }
.fc .fc-button-primary:hover { background: #4338ca; border-color: #4338ca; }
.fc .fc-button-primary:not(:disabled).fc-button-active { background: #3730a3; border-color: #3730a3; }
.fc-event { border-radius: 6px; border: none; font-size: .8rem; }
.fc-day-today { background: #eef2ff !important; }
#event-modal .badge-member { padding: .3rem .6rem; border-radius: 20px; font-size: .8rem; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-calendar3 me-2"></i>Calendrier familial</h4>
        <p class="text-muted mb-0">Planning commun du foyer</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal">
        <i class="bi bi-plus-lg me-1"></i>Ajouter un événement
    </button>
</div>

{{-- Légende membres --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    @foreach($members as $member)
    <span class="badge rounded-pill px-3 py-2" style="background:{{ $member->pivot->color }}30;color:{{ $member->pivot->color }};border:1.5px solid {{ $member->pivot->color }}">
        {{ $member->name }}
    </span>
    @endforeach
</div>

<div class="card">
    <div class="card-body p-3">
        <div id="calendar"></div>
    </div>
</div>

{{-- Modal Ajouter --}}
<div class="modal fade" id="addEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-calendar-plus me-2"></i>Nouvel événement</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('calendar.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required placeholder="Ex: RDV dentiste">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Catégorie</label>
                            <select name="category" class="form-select">
                                <optgroup label="Médical">
                                    <option value="rdv_medical">🏥 RDV médical</option>
                                </optgroup>
                                <optgroup label="Véhicule">
                                    <option value="ct_auto">🚗 Contrôle technique auto</option>
                                    <option value="ct_moto">🏍️ Contrôle technique moto</option>
                                    <option value="rdv_garage">🔧 RDV garage / révision</option>
                                </optgroup>
                                <optgroup label="Famille">
                                    <option value="ecole">📚 École</option>
                                    <option value="sport">⚽ Sport</option>
                                    <option value="anniversaire">🎂 Anniversaire</option>
                                    <option value="sortie">🎉 Sortie / loisirs</option>
                                    <option value="vacances">🏖️ Vacances</option>
                                </optgroup>
                                <optgroup label="Autre">
                                    <option value="travail">💼 Travail</option>
                                    <option value="maison">🏠 Maison</option>
                                    <option value="autre">📅 Autre</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Assigné à</label>
                            <select name="assigned_to" class="form-select">
                                <option value="">Tout le foyer</option>
                                @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Début <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="start_at" class="form-control" id="start_at" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fin</label>
                            <input type="datetime-local" name="end_at" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Couleur</label>
                            <input type="color" name="color" class="form-control form-control-color" value="#4f46e5">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lieu</label>
                            <input type="text" name="location" class="form-control" placeholder="Adresse ou lieu">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="all_day" class="form-check-input" id="all_day" value="1">
                                <label class="form-check-label" for="all_day">Toute la journée</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Détails..."></textarea>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info py-2 mb-0 d-flex align-items-center gap-2" id="auto-reminder-info" style="display:none!important">
                                <i class="bi bi-bell-fill"></i>
                                <span id="auto-reminder-text">Un rappel automatique sera créé avant cet événement.</span>
                            </div>
                            <div class="form-check mt-2" id="auto-reminder-check" style="display:none">
                                <input type="checkbox" name="auto_reminder" class="form-check-input" id="auto_reminder" value="1" checked>
                                <label class="form-check-label" for="auto_reminder">Créer le rappel automatique</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Voir/Supprimer --}}
<div class="modal fade" id="viewEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" id="viewEventHeader">
                <h5 class="modal-title" id="viewEventTitle"></h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewEventBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-primary btn-sm" id="editEventButton">
                    <i class="bi bi-pencil-square me-1"></i>Modifier
                </button>
                <form id="deleteEventForm" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Supprimer</button>
                </form>
                <button class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Modifier --}}
<div class="modal fade" id="editEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Modifier l'&eacute;v&eacute;nement</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editEventForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" id="edit_title" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Cat&eacute;gorie</label>
                            <select name="category" class="form-select" id="edit_category">
                                <optgroup label="M&eacute;dical">
                                    <option value="rdv_medical">RDV m&eacute;dical</option>
                                </optgroup>
                                <optgroup label="V&eacute;hicule">
                                    <option value="ct_auto">Contr&ocirc;le technique auto</option>
                                    <option value="ct_moto">Contr&ocirc;le technique moto</option>
                                    <option value="rdv_garage">RDV garage / r&eacute;vision</option>
                                </optgroup>
                                <optgroup label="Famille">
                                    <option value="ecole">&Eacute;cole</option>
                                    <option value="sport">Sport</option>
                                    <option value="anniversaire">Anniversaire</option>
                                    <option value="sortie">Sortie / loisirs</option>
                                    <option value="vacances">Vacances</option>
                                </optgroup>
                                <optgroup label="Autre">
                                    <option value="travail">Travail</option>
                                    <option value="maison">Maison</option>
                                    <option value="autre">Autre</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Assign&eacute; &agrave;</label>
                            <select name="assigned_to" class="form-select" id="edit_assigned_to">
                                <option value="">Tout le foyer</option>
                                @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">D&eacute;but <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="start_at" class="form-control" id="edit_start_at" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fin</label>
                            <input type="datetime-local" name="end_at" class="form-control" id="edit_end_at">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Couleur</label>
                            <input type="color" name="color" class="form-control form-control-color" id="edit_color" value="#4f46e5">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lieu</label>
                            <input type="text" name="location" class="form-control" id="edit_location">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="all_day" class="form-check-input" id="edit_all_day" value="1">
                                <label class="form-check-label" for="edit_all_day">Toute la journ&eacute;e</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" id="edit_description" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/locales/fr.global.min.js"></script>
<script>
// Rappels automatiques par catégorie
const autoReminderConfig = {
    'ct_auto':      { days: 30, label: '🔔 Rappel automatique 30 jours avant (CT auto)' },
    'ct_moto':      { days: 30, label: '🔔 Rappel automatique 30 jours avant (CT moto)' },
    'rdv_garage':   { days: 7,  label: '🔔 Rappel automatique 7 jours avant (garage)' },
    'rdv_medical':  { days: 3,  label: '🔔 Rappel automatique 3 jours avant (RDV médical)' },
    'anniversaire': { days: 7,  label: '🔔 Rappel automatique 7 jours avant (anniversaire)' },
    'ecole':        { days: 1,  label: '🔔 Rappel automatique la veille (école)' },
    'vacances':     { days: 7,  label: '🔔 Rappel automatique 7 jours avant (vacances)' },
};

let selectedCalendarEvent = null;

function toDateTimeLocalValue(date) {
    if (!date) return '';

    const pad = value => String(value).padStart(2, '0');
    return [
        date.getFullYear(),
        pad(date.getMonth() + 1),
        pad(date.getDate()),
    ].join('-') + 'T' + [
        pad(date.getHours()),
        pad(date.getMinutes()),
    ].join(':');
}

document.querySelector('[name="category"]')?.addEventListener('change', function() {
    const info  = document.getElementById('auto-reminder-info');
    const check = document.getElementById('auto-reminder-check');
    const text  = document.getElementById('auto-reminder-text');
    const cfg   = autoReminderConfig[this.value];
    if (cfg) {
        info.style.display  = 'flex';
        check.style.display = 'block';
        text.textContent    = cfg.label;
    } else {
        info.style.display  = 'none';
        check.style.display = 'none';
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'fr',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        buttonText: {
            today:    "Aujourd'hui",
            month:    'Mois',
            week:     'Semaine',
            day:      'Jour',
            list:     'Liste',
        },
        height: 'auto',
        events: '{{ route('calendar.api') }}',
        eventClick: function(info) {
            const e = info.event;
            const p = e.extendedProps;
            selectedCalendarEvent = e;
            document.getElementById('viewEventTitle').textContent = e.title;
            document.getElementById('viewEventHeader').style.borderLeftColor = e.backgroundColor;
            document.getElementById('viewEventHeader').style.borderLeftWidth = '4px';
            document.getElementById('viewEventHeader').style.borderLeftStyle = 'solid';

            let body = '';
            const catLabels = {
                'rdv_medical': '🏥 RDV médical', 'ecole': '📚 École', 'sport': '⚽ Sport',
                'sortie': '🎉 Sortie', 'ct_auto': '🚗 CT Auto', 'ct_moto': '🏍️ CT Moto',
                'rdv_garage': '🔧 Garage', 'anniversaire': '🎂 Anniversaire',
                'vacances': '🏖️ Vacances', 'travail': '💼 Travail', 'maison': '🏠 Maison', 'autre': '📅 Autre'
            };
            if(p.category) body += `<div class="mb-2"><span class="badge bg-secondary">${catLabels[p.category] || p.category}</span></div>`;
            if(!e.allDay) body += `<p class="mb-1"><i class="bi bi-clock me-2 text-muted"></i>${p.start_local ? p.start_local.replace('T', ' ') : ''}</p>`;
            if(e.allDay) body += `<p class="mb-1"><i class="bi bi-calendar-check me-2 text-muted"></i>Toute la journée</p>`;
            if(p.location) body += `<p class="mb-1"><i class="bi bi-geo-alt me-2 text-muted"></i>${p.location}</p>`;
            if(p.assigned_to) body += `<p class="mb-1"><i class="bi bi-person me-2 text-muted"></i>${p.assigned_to}</p>`;
            if(p.description) body += `<p class="mb-0 text-muted mt-2">${p.description}</p>`;

            document.getElementById('viewEventBody').innerHTML = body;
            document.getElementById('deleteEventForm').action = `{{ url('calendar') }}/${e.id}`;
            document.getElementById('editEventForm').action = `{{ url('calendar') }}/${e.id}`;
            new bootstrap.Modal(document.getElementById('viewEventModal')).show();
        },
        dateClick: function(info) {
            const dt = info.dateStr + 'T08:00';
            document.getElementById('start_at').value = dt;
            new bootstrap.Modal(document.getElementById('addEventModal')).show();
        }
    });
    calendar.render();

    document.getElementById('editEventButton')?.addEventListener('click', function() {
        if (!selectedCalendarEvent) return;

        const e = selectedCalendarEvent;
        const p = e.extendedProps;

        document.getElementById('editEventForm').action = `{{ url('calendar') }}/${e.id}`;
        document.getElementById('edit_title').value = e.title || '';
        document.getElementById('edit_category').value = p.category || 'autre';
        document.getElementById('edit_assigned_to').value = p.assigned_to_id || '';
        document.getElementById('edit_start_at').value = p.start_local || toDateTimeLocalValue(e.start);
        document.getElementById('edit_end_at').value = p.end_local || toDateTimeLocalValue(e.end);
        document.getElementById('edit_color').value = e.backgroundColor || '#4f46e5';
        document.getElementById('edit_location').value = p.location || '';
        document.getElementById('edit_all_day').checked = e.allDay;
        document.getElementById('edit_description').value = p.description || '';

        bootstrap.Modal.getOrCreateInstance(document.getElementById('viewEventModal')).hide();

        setTimeout(function() {
            document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editEventModal')).show();
        }, 150);
    });
});
</script>
@endpush
@endsection
