@extends('layouts.app')
@section('title', 'Rappels')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-bell me-2"></i>Rappels intelligents</h4>
        <p class="text-muted mb-0">Ne ratez plus aucune échéance</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addReminderModal">
        <i class="bi bi-plus-lg me-1"></i>Ajouter
    </button>
</div>

<div class="row g-4">
    <div class="col-md-8">
        {{-- En attente --}}
        <div class="card mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-alarm me-2 text-warning"></i>En attente</h6>
                <span class="badge bg-warning text-dark">{{ $upcoming->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($upcoming as $reminder)
                @php
                    $isOverdue = $reminder->isOverdue();
                    $typeIcons = ['facture'=>'💳','rdv'=>'📅','devoir'=>'📚','document'=>'📄','autre'=>'🔔'];
                @endphp
                <div class="d-flex align-items-center gap-3 p-3 border-bottom @if($isOverdue) bg-danger bg-opacity-5 @endif">
                    <div class="stat-icon" style="width:42px;height:42px;border-radius:10px;font-size:1.3rem;background:{{ $isOverdue ? '#fee2e2' : '#fef3c7' }}">
                        {{ $typeIcons[$reminder->type] ?? '🔔' }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $reminder->title }}</div>
                        @if($reminder->description)
                            <div class="text-muted small">{{ $reminder->description }}</div>
                        @endif
                        <div class="{{ $isOverdue ? 'text-danger' : 'text-muted' }} small">
                            <i class="bi bi-clock me-1"></i>
                            @if($isOverdue)
                                En retard · {{ $reminder->remind_at->isoFormat('D MMM YYYY [à] HH:mm') }}
                            @else
                                {{ $reminder->remind_at->diffForHumans() }} · {{ $reminder->remind_at->isoFormat('D MMM [à] HH:mm') }}
                            @endif
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <form action="{{ route('reminders.toggle', $reminder) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-success" title="Marquer comme fait">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                        <form action="{{ route('reminders.destroy', $reminder) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-bell-slash display-4 d-block mb-2"></i>
                    Aucun rappel en attente
                </div>
                @endforelse
            </div>
        </div>

        {{-- Faits --}}
        @if($done->count() > 0)
        <div class="card">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0 text-muted"><i class="bi bi-check-all me-2"></i>Terminés</h6>
            </div>
            <div class="card-body p-0">
                @foreach($done as $reminder)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom opacity-75">
                    <div style="width:42px;height:42px;border-radius:10px;font-size:1.3rem;display:flex;align-items:center;justify-content:center;background:#dcfce7">
                        ✅
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold text-decoration-line-through text-muted">{{ $reminder->title }}</div>
                        <div class="text-muted small">{{ $reminder->remind_at->isoFormat('D MMM YYYY') }}</div>
                    </div>
                    <div class="d-flex gap-1">
                        <form action="{{ route('reminders.toggle', $reminder) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-secondary" title="Remettre en attente">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                        </form>
                        <form action="{{ route('reminders.destroy', $reminder) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="col-md-4">

        {{-- Stats --}}
        <div class="card mb-4">
            <div class="card-header py-3"><h6 class="fw-semibold mb-0">Par type</h6></div>
            <div class="card-body">
                @php
                    $typeLabels = ['facture'=>'💳 Factures','rdv'=>'📅 RDV','devoir'=>'📚 Devoirs','document'=>'📄 Documents','autre'=>'🔔 Autres'];
                    $byType = $upcoming->groupBy('type');
                @endphp
                @foreach($typeLabels as $t => $label)
                @php $count = $byType->get($t, collect())->count() @endphp
                @if($count > 0)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small">{{ $label }}</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $count }}</span>
                </div>
                @endif
                @endforeach
                @if($upcoming->count() === 0)
                <div class="text-center text-muted small py-2">Aucun rappel actif</div>
                @endif
            </div>
        </div>

        {{-- Templates prédéfinis --}}
        <div class="card">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0"><i class="bi bi-lightning-charge me-2 text-warning"></i>Rappels rapides</h6>
                <div class="text-muted small mt-1">Cliquez pour pré-remplir le formulaire</div>
            </div>
            <div class="card-body p-2">
                @php
                $templates = [
                    ['icon'=>'🚗', 'group'=>'Véhicule', 'items'=>[
                        ['title'=>'Contrôle technique auto', 'type'=>'facture', 'desc'=>'Renouvellement CT obligatoire (tous les 2 ans)'],
                        ['title'=>'Contrôle technique moto', 'type'=>'facture', 'desc'=>'Renouvellement CT moto obligatoire'],
                        ['title'=>'Révision / vidange voiture', 'type'=>'rdv', 'desc'=>'Entretien annuel du véhicule'],
                        ['title'=>'Renouvellement assurance auto', 'type'=>'facture', 'desc'=>'Échéance assurance automobile'],
                    ]],
                    ['icon'=>'🏠', 'group'=>'Logement', 'items'=>[
                        ['title'=>'Renouvellement assurance habitation', 'type'=>'facture', 'desc'=>'Échéance assurance habitation annuelle'],
                        ['title'=>'Ramonage cheminée', 'type'=>'rdv', 'desc'=>'Ramonage obligatoire 1x/an'],
                        ['title'=>'Révision chaudière', 'type'=>'rdv', 'desc'=>'Entretien annuel chaudière obligatoire'],
                        ['title'=>'Taxe foncière', 'type'=>'facture', 'desc'=>'Paiement taxe foncière (octobre)'],
                    ]],
                    ['icon'=>'❤️', 'group'=>'Santé', 'items'=>[
                        ['title'=>'RDV dentiste (bilan annuel)', 'type'=>'rdv', 'desc'=>'Contrôle dentaire annuel recommandé'],
                        ['title'=>'RDV ophtalmologue', 'type'=>'rdv', 'desc'=>'Contrôle vue tous les 2 ans'],
                        ['title'=>'Renouvellement ordonnance', 'type'=>'rdv', 'desc'=>'Ordonnance médicament à renouveler'],
                        ['title'=>'Vaccin grippe', 'type'=>'rdv', 'desc'=>'Vaccination antigrippale (automne)'],
                    ]],
                    ['icon'=>'📄', 'group'=>'Documents', 'items'=>[
                        ['title'=>'Renouvellement passeport / CNI', 'type'=>'document', 'desc'=>'Document d\'identité à renouveler (valable 10 ans)'],
                        ['title'=>'Déclaration d\'impôts', 'type'=>'facture', 'desc'=>'Déclaration revenus (mai chaque année)'],
                        ['title'=>'Renouvellement mutuelle', 'type'=>'facture', 'desc'=>'Résiliation/renouvellement mutuelle santé'],
                    ]],
                    ['icon'=>'👦', 'group'=>'Enfants', 'items'=>[
                        ['title'=>'Réinscription activités sportives', 'type'=>'autre', 'desc'=>'Renouvellement inscription club/activité'],
                        ['title'=>'Renouvellement carte de cantine', 'type'=>'facture', 'desc'=>'Rechargement carte cantine scolaire'],
                        ['title'=>'Vaccins obligatoires enfant', 'type'=>'rdv', 'desc'=>'Calendrier vaccinal à jour'],
                    ]],
                ];
                @endphp

                @foreach($templates as $group)
                <div class="mb-1">
                    <div class="px-2 py-1 text-muted small fw-semibold" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px">
                        {{ $group['icon'] }} {{ $group['group'] }}
                    </div>
                    @foreach($group['items'] as $tpl)
                    <button type="button"
                        class="btn btn-light btn-sm w-100 text-start mb-1 template-btn"
                        style="font-size:.82rem;padding:.35rem .65rem"
                        data-title="{{ $tpl['title'] }}"
                        data-type="{{ $tpl['type'] }}"
                        data-desc="{{ $tpl['desc'] }}"
                        data-bs-toggle="modal" data-bs-target="#addReminderModal">
                        {{ $tpl['title'] }}
                    </button>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Modal Ajouter --}}
<div class="modal fade" id="addReminderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-bell-plus me-2"></i>Nouveau rappel</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('reminders.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div id="template-banner" class="alert alert-info py-2 mb-3 d-none">
                        <i class="bi bi-lightning-charge-fill me-2"></i>
                        <span id="template-banner-text"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="reminder-title" class="form-control" required placeholder="Ex: Renouveler assurance habitation">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Type</label>
                        <select name="type" id="reminder-type" class="form-select">
                            <option value="facture">💳 Facture à payer</option>
                            <option value="rdv">📅 RDV / rendez-vous</option>
                            <option value="devoir">📚 Devoir enfant</option>
                            <option value="document">📄 Document expirant</option>
                            <option value="autre">🔔 Autre</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date et heure <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="remind_at" id="reminder-date" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="reminder-desc" class="form-control" rows="2" placeholder="Détails..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Créer le rappel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
// Pré-remplissage depuis les templates rapides
document.querySelectorAll('.template-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const title = this.dataset.title;
        const type  = this.dataset.type;
        const desc  = this.dataset.desc;

        document.getElementById('reminder-title').value = title;
        document.getElementById('reminder-desc').value  = desc;

        // Sélectionner le bon type
        const sel = document.getElementById('reminder-type');
        for (let opt of sel.options) {
            if (opt.value === type) { opt.selected = true; break; }
        }

        // Bannière info
        const banner = document.getElementById('template-banner');
        document.getElementById('template-banner-text').textContent =
            'Template "' + title + '" chargé — choisissez la date puis enregistrez.';
        banner.classList.remove('d-none');

        // Mettre le focus sur la date
        setTimeout(() => document.getElementById('reminder-date').focus(), 300);
    });
});

// Réinitialiser le modal à la fermeture
document.getElementById('addReminderModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('reminder-title').value = '';
    document.getElementById('reminder-desc').value  = '';
    document.getElementById('reminder-date').value  = '';
    document.getElementById('reminder-type').selectedIndex = 0;
    document.getElementById('template-banner').classList.add('d-none');
});
</script>
@endpush
@endsection
