@extends('layouts.app')
@section('title', $vehicle->name)

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('vehicles.index') }}" class="btn btn-sm btn-light">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
    <div class="flex-grow-1">
        <h4 class="fw-bold mb-0">{{ $vehicle->name }}</h4>
        <p class="text-muted mb-0 small">{{ $vehicle->brand }} {{ $vehicle->model }} {{ $vehicle->year ? '('.$vehicle->year.')' : '' }}</p>
    </div>
    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMaintenanceModal">
        <i class="bi bi-tools me-1"></i>Entretien
    </button>
</div>

<div class="row g-4">
    {{-- Infos véhicule --}}
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0"><i class="bi bi-info-circle me-2"></i>Informations</h6>
            </div>
            <div class="card-body">
                @if($vehicle->plate)
                <div class="text-center mb-3">
                    <span class="badge bg-dark text-white fs-6 px-4 py-2" style="font-family:monospace;letter-spacing:2px">
                        {{ strtoupper($vehicle->plate) }}
                    </span>
                </div>
                @endif
                <table class="table table-sm table-borderless mb-0">
                    @if($vehicle->type)
                    <tr><td class="text-muted small">Type</td><td class="small fw-semibold">{{ ucfirst($vehicle->type) }}</td></tr>
                    @endif
                    @if($vehicle->color)
                    <tr><td class="text-muted small">Couleur</td><td class="small fw-semibold">{{ $vehicle->color }}</td></tr>
                    @endif
                    @if($vehicle->vin)
                    <tr><td class="text-muted small">VIN</td><td class="small fw-semibold" style="font-family:monospace">{{ $vehicle->vin }}</td></tr>
                    @endif
                    @if($vehicle->mileage)
                    <tr><td class="text-muted small">Kilométrage</td><td class="small fw-semibold">{{ number_format($vehicle->mileage, 0, ',', ' ') }} km</td></tr>
                    @endif
                    @if($vehicle->user)
                    <tr><td class="text-muted small">Responsable</td><td class="small fw-semibold">{{ $vehicle->user->name }}</td></tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- Échéances --}}
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-calendar-event me-2"></i>Échéances</h6>
                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#updateCtModal" title="Modifier les dates CT / Assurance">
                    <i class="bi bi-pencil"></i>
                </button>
            </div>
            <div class="card-body">
                @php
                    $insuranceDays = $vehicle->insurance_expiry ? (int) now()->diffInDays(\Carbon\Carbon::parse($vehicle->insurance_expiry), false) : null;
                    $ctDays = $vehicle->next_ct_date ? (int) now()->diffInDays(\Carbon\Carbon::parse($vehicle->next_ct_date), false) : null;
                @endphp

                @if($vehicle->insurance_expiry)
                <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded {{ $insuranceDays !== null && $insuranceDays < 30 ? 'bg-danger bg-opacity-5' : 'bg-light' }}">
                    <div>
                        <div class="small fw-semibold">Assurance</div>
                        <div class="text-muted" style="font-size:.75rem">{{ \Carbon\Carbon::parse($vehicle->insurance_expiry)->isoFormat('D MMM YYYY') }}</div>
                    </div>
                    @if($insuranceDays !== null)
                    <span class="badge {{ $insuranceDays < 0 ? 'bg-danger' : ($insuranceDays < 30 ? 'bg-warning text-dark' : 'bg-success') }}">
                        {{ $insuranceDays < 0 ? 'Expiré' : 'J-'.$insuranceDays }}
                    </span>
                    @endif
                </div>
                @endif

                @if($vehicle->ct_date)
                <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded bg-light">
                    <div>
                        <div class="small fw-semibold">Dernier CT</div>
                        <div class="text-muted" style="font-size:.75rem">{{ \Carbon\Carbon::parse($vehicle->ct_date)->isoFormat('D MMM YYYY') }}</div>
                    </div>
                    <i class="bi bi-check-circle text-success"></i>
                </div>
                @endif

                @if($vehicle->next_ct_date)
                <div class="d-flex justify-content-between align-items-center p-2 rounded {{ $ctDays !== null && $ctDays < 30 ? 'bg-warning bg-opacity-10' : 'bg-light' }}">
                    <div>
                        <div class="small fw-semibold">Prochain CT</div>
                        <div class="text-muted" style="font-size:.75rem">{{ \Carbon\Carbon::parse($vehicle->next_ct_date)->isoFormat('D MMM YYYY') }}</div>
                    </div>
                    @if($ctDays !== null)
                    <span class="badge {{ $ctDays < 0 ? 'bg-danger' : ($ctDays < 30 ? 'bg-warning text-dark' : 'bg-secondary') }}">
                        {{ $ctDays < 0 ? 'Dépassé' : 'J-'.$ctDays }}
                    </span>
                    @endif
                </div>
                @endif

                @if(!$vehicle->insurance_expiry && !$vehicle->ct_date && !$vehicle->next_ct_date)
                <p class="text-muted small mb-0 text-center py-2">Aucune échéance renseignée</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Historique entretiens --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-tools me-2"></i>Historique des entretiens</h6>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addMaintenanceModal">
                    <i class="bi bi-plus-lg me-1"></i>Ajouter
                </button>
            </div>
            <div class="card-body p-0">
                @forelse($vehicle->maintenances->sortByDesc('date') as $maint)
                <div class="d-flex align-items-start gap-3 p-3 border-bottom">
                    <div class="stat-icon" style="background:#f3f4f6;color:#374151;width:42px;height:42px;border-radius:10px;font-size:1.2rem;flex-shrink:0">
                        <i class="bi bi-wrench"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $maint->type }}</div>
                        <div class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($maint->date)->isoFormat('D MMM YYYY') }}
                            @if($maint->mileage)
                                · <i class="bi bi-speedometer2 me-1"></i>{{ number_format($maint->mileage, 0, ',', ' ') }} km
                            @endif
                            @if($maint->garage)
                                · <i class="bi bi-shop me-1"></i>{{ $maint->garage }}
                            @endif
                        </div>
                        @if($maint->cost)
                            <div class="text-muted small"><i class="bi bi-currency-euro me-1"></i>{{ number_format($maint->cost, 2, ',', ' ') }} €</div>
                        @endif
                        @if($maint->next_date || $maint->next_mileage)
                            <div class="text-warning small mt-1">
                                <i class="bi bi-arrow-repeat me-1"></i>Prochain :
                                @if($maint->next_date) {{ \Carbon\Carbon::parse($maint->next_date)->isoFormat('D MMM YYYY') }} @endif
                                @if($maint->next_mileage) / {{ number_format($maint->next_mileage, 0, ',', ' ') }} km @endif
                            </div>
                        @endif
                        @if($maint->notes)
                            <div class="text-muted small mt-1 fst-italic">{{ $maint->notes }}</div>
                        @endif
                    </div>
                    <form action="{{ route('vehicles.maintenances.destroy', [$vehicle, $maint]) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @empty
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-tools display-4 d-block mb-2"></i>
                    Aucun entretien enregistré
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Notes --}}
@if($vehicle->notes)
<div class="card mt-4">
    <div class="card-header py-3"><h6 class="fw-semibold mb-0"><i class="bi bi-sticky me-2"></i>Notes</h6></div>
    <div class="card-body">{{ $vehicle->notes }}</div>
</div>
@endif

{{-- Modal mise à jour CT / Assurance --}}
<div class="modal fade" id="updateCtModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title"><i class="bi bi-calendar-check me-2"></i>Mettre à jour les échéances</h6>
                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
                @csrf @method('PUT')
                {{-- Champs cachés pour ne pas écraser les autres données --}}
                <input type="hidden" name="name"  value="{{ $vehicle->name }}">
                <input type="hidden" name="brand" value="{{ $vehicle->brand }}">
                <input type="hidden" name="model" value="{{ $vehicle->model }}">
                <input type="hidden" name="year"  value="{{ $vehicle->year }}">
                <input type="hidden" name="plate" value="{{ $vehicle->plate }}">
                <input type="hidden" name="color" value="{{ $vehicle->color }}">
                <input type="hidden" name="mileage" value="{{ $vehicle->mileage }}">
                <input type="hidden" name="notes" value="{{ $vehicle->notes }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            <i class="bi bi-check-circle text-success me-1"></i>Dernier CT
                        </label>
                        <input type="date" name="ct_date" id="ct_date_input" class="form-control"
                               value="{{ $vehicle->ct_date ? \Carbon\Carbon::parse($vehicle->ct_date)->format('Y-m-d') : '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            <i class="bi bi-calendar-event me-1"></i>Prochain CT
                            <span class="text-muted fw-normal">(calculé automatiquement)</span>
                        </label>
                        <input type="date" name="next_ct_date" id="next_ct_date_input" class="form-control"
                               value="{{ $vehicle->next_ct_date ? \Carbon\Carbon::parse($vehicle->next_ct_date)->format('Y-m-d') : '' }}">
                        <div class="form-text">Rempli automatiquement — {{ $vehicle->type === 'moto' ? 'dernier CT + 3 ans (moto)' : 'dernier CT + 2 ans (voiture)' }}.</div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-semibold small">
                            <i class="bi bi-shield-check me-1"></i>Expiration assurance
                        </label>
                        <input type="date" name="insurance_expiry" class="form-control"
                               value="{{ $vehicle->insurance_expiry ? \Carbon\Carbon::parse($vehicle->insurance_expiry)->format('Y-m-d') : '' }}">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary btn-sm"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal ajouter entretien --}}
<div class="modal fade" id="addMaintenanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-tools me-2"></i>Nouvel entretien</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('vehicles.maintenances.store', $vehicle) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Type d'entretien <span class="text-danger">*</span></label>
                        <input type="text" name="type" class="form-control" required placeholder="Ex: Vidange, Révision, Pneus…">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Kilométrage</label>
                            <input type="number" name="mileage" class="form-control" placeholder="{{ $vehicle->mileage }}" min="0">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Coût (€)</label>
                            <input type="number" name="cost" class="form-control" step="0.01" min="0" placeholder="0.00">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Garage / Atelier</label>
                            <input type="text" name="garage" class="form-control" placeholder="Nom du garage">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Prochain (date)</label>
                            <input type="date" name="next_date" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Prochain (km)</label>
                            <input type="number" name="next_mileage" class="form-control" min="0">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
const YEARS = '{{ $vehicle->type }}' === 'moto' ? 3 : 2;

function calcNextCt(dateStr) {
    if (!dateStr) return;
    const next = new Date(dateStr);
    next.setFullYear(next.getFullYear() + YEARS);
    const y = next.getFullYear();
    const m = String(next.getMonth() + 1).padStart(2, '0');
    const d = String(next.getDate()).padStart(2, '0');
    document.getElementById('next_ct_date_input').value = `${y}-${m}-${d}`;
}

// Recalcul quand on change la date
document.getElementById('ct_date_input')?.addEventListener('change', function () {
    calcNextCt(this.value);
});

// Recalcul automatique à l'ouverture du modal si next_ct vide
document.getElementById('updateCtModal')?.addEventListener('show.bs.modal', function () {
    const ctInput   = document.getElementById('ct_date_input');
    const nextInput = document.getElementById('next_ct_date_input');
    if (ctInput?.value && !nextInput?.value) {
        calcNextCt(ctInput.value);
    }
});
</script>
@endpush
@endsection
