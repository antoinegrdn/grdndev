@extends('layouts.app')
@section('title', 'Calendrier')

@section('page-title')
    <i class="bi bi-calendar3 me-2 text-primary"></i>Calendrier
@endsection

@section('quick-action')
    <a href="{{ route('interventions.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Intervention
    </a>
@endsection

@section('content')
<div class="mf-card">
    <div class="mf-card-header flex-wrap gap-2">
        @if(auth()->user()->isOwnerOrAdmin() && $technicians->count() > 0)
            <div class="d-flex align-items-center gap-2">
                <label class="small fw-medium text-muted">Technicien :</label>
                <select id="technicianFilter" class="form-select form-select-sm" style="width:auto">
                    <option value="">Tous</option>
                    @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="d-flex gap-2 ms-auto flex-wrap align-items-center small text-muted">
            <span><span class="d-inline-block rounded me-1" style="width:12px;height:12px;background:#f59e0b"></span>En attente</span>
            <span><span class="d-inline-block rounded me-1" style="width:12px;height:12px;background:#3b82f6"></span>En cours</span>
            <span><span class="d-inline-block rounded me-1" style="width:12px;height:12px;background:#10b981"></span>Terminé</span>
            <span><span class="d-inline-block rounded me-1" style="width:12px;height:12px;background:#ef4444"></span>Urgent</span>
        </div>
    </div>
    <div class="mf-card-body p-3">
        <div id="maintflowCalendar"></div>
    </div>
</div>
@endsection

@push('head-styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/fr.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendar = new FullCalendar.Calendar(document.getElementById('maintflowCalendar'), {
        locale: 'fr',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
        },
        buttonText: { today: "Aujourd'hui", month: 'Mois', week: 'Semaine', day: 'Jour', list: 'Liste' },
        editable: true,
        droppable: true,
        height: 'auto',
        events: function(info, successCallback, failureCallback) {
            const techId = document.getElementById('technicianFilter')?.value || '';
            fetch(`/api/calendrier/evenements?start=${info.startStr}&end=${info.endStr}&technician_id=${techId}`, {
                headers: { 'X-CSRF-TOKEN': window.csrfToken, 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(successCallback)
            .catch(failureCallback);
        },
        eventDrop: function(info) {
            fetch(`/api/calendrier/deplacer/${info.event.id}`, {
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': window.csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify({ start: info.event.start.toISOString() }),
            }).then(r => {
                if (!r.ok) { info.revert(); showToast('Erreur lors du déplacement.', 'error'); }
                else showToast('Intervention déplacée.');
            });
        },
        eventClick: function(info) {
            window.location.href = info.event.url;
            info.jsEvent.preventDefault();
        },
        eventDidMount: function(info) {
            const props = info.event.extendedProps;
            const tooltip = `${props.client}\n${props.technician}\n${props.status}`;
            info.el.title = tooltip;
        },
    });

    calendar.render();

    document.getElementById('technicianFilter')?.addEventListener('change', () => calendar.refetchEvents());
});
</script>
@endpush
