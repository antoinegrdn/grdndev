@extends('layouts.app')
@section('title', 'Véhicules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-car-front me-2"></i>Véhicules</h4>
        <p class="text-muted mb-0">{{ $vehicles->count() }} véhicule(s) enregistré(s)</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
        <i class="bi bi-plus-lg me-1"></i>Ajouter un véhicule
    </button>
</div>

@if($vehicles->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-car-front display-4 d-block mb-3"></i>
        <p class="mb-2">Aucun véhicule enregistré</p>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
            Ajouter mon premier véhicule
        </button>
    </div>
</div>
@else
<div class="row g-4">
    @foreach($vehicles as $vehicle)
    @php
        $insuranceAlert = $vehicle->insurance_expiry && \Carbon\Carbon::parse($vehicle->insurance_expiry)->diffInDays(now(), false) > -30;
        $ctAlert = $vehicle->next_ct_date && \Carbon\Carbon::parse($vehicle->next_ct_date)->diffInDays(now(), false) > -30;
        $typeIcons = ['voiture' => 'bi-car-front', 'moto' => 'bi-bicycle', 'autre' => 'bi-vehicle-front'];
    @endphp
    <div class="col-md-6 col-xl-4">
        <div class="card h-100 {{ ($insuranceAlert || $ctAlert) ? 'border-warning' : '' }}">
            <div class="card-header py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background:#e0e7ff;color:#4f46e5;width:44px;height:44px;border-radius:12px">
                            <i class="bi {{ $typeIcons[$vehicle->type] ?? 'bi-car-front' }} fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold">{{ $vehicle->name }}</div>
                            <div class="text-muted small">{{ $vehicle->brand }} {{ $vehicle->model }} {{ $vehicle->year ? '('.$vehicle->year.')' : '' }}</div>
                        </div>
                    </div>
                    @if($vehicle->plate)
                        <span class="badge bg-dark text-white" style="font-family:monospace">{{ strtoupper($vehicle->plate) }}</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    @if($vehicle->mileage)
                    <div class="col-6">
                        <div class="text-muted" style="font-size:.72rem">Kilométrage</div>
                        <div class="fw-semibold small">{{ number_format($vehicle->mileage, 0, ',', ' ') }} km</div>
                    </div>
                    @endif
                    @if($vehicle->color)
                    <div class="col-6">
                        <div class="text-muted" style="font-size:.72rem">Couleur</div>
                        <div class="fw-semibold small">{{ $vehicle->color }}</div>
                    </div>
                    @endif
                    @if($vehicle->insurance_expiry)
                    <div class="col-6">
                        <div class="text-muted" style="font-size:.72rem">Assurance</div>
                        <div class="fw-semibold small {{ $insuranceAlert ? 'text-danger' : '' }}">
                            {{ \Carbon\Carbon::parse($vehicle->insurance_expiry)->isoFormat('D MMM YYYY') }}
                            @if($insuranceAlert) <i class="bi bi-exclamation-triangle-fill text-warning ms-1"></i> @endif
                        </div>
                    </div>
                    @endif
                    @if($vehicle->next_ct_date)
                    <div class="col-6">
                        <div class="text-muted" style="font-size:.72rem">Prochain CT</div>
                        <div class="fw-semibold small {{ $ctAlert ? 'text-danger' : '' }}">
                            {{ \Carbon\Carbon::parse($vehicle->next_ct_date)->isoFormat('D MMM YYYY') }}
                            @if($ctAlert) <i class="bi bi-exclamation-triangle-fill text-warning ms-1"></i> @endif
                        </div>
                    </div>
                    @endif
                </div>

                @if($vehicle->maintenances->count() > 0)
                <div class="border-top pt-2 mt-2">
                    <div class="text-muted small mb-1"><i class="bi bi-tools me-1"></i>{{ $vehicle->maintenances->count() }} entretien(s)</div>
                    @php $last = $vehicle->maintenances->sortByDesc('date')->first() @endphp
                    <div class="text-muted" style="font-size:.75rem">Dernier : {{ $last->type }} – {{ \Carbon\Carbon::parse($last->date)->isoFormat('D MMM YYYY') }}</div>
                </div>
                @endif
            </div>
            <div class="card-footer bg-transparent d-flex gap-2">
                <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                    <i class="bi bi-eye me-1"></i>Voir
                </a>
                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editVehicle{{ $vehicle->id }}Modal">
                    <i class="bi bi-pencil"></i>
                </button>
                <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Supprimer ce véhicule ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal modifier --}}
    <div class="modal fade" id="editVehicle{{ $vehicle->id }}Modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier – {{ $vehicle->name }}</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nom *</label>
                                <input type="text" name="name" class="form-control" value="{{ $vehicle->name }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Marque</label>
                                <input type="text" name="brand" class="form-control" value="{{ $vehicle->brand }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Modèle</label>
                                <input type="text" name="model" class="form-control" value="{{ $vehicle->model }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Année</label>
                                <input type="number" name="year" class="form-control" value="{{ $vehicle->year }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Plaque</label>
                                <input type="text" name="plate" class="form-control" value="{{ $vehicle->plate }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Couleur</label>
                                <input type="text" name="color" class="form-control" value="{{ $vehicle->color }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Km</label>
                                <input type="number" name="mileage" class="form-control" value="{{ $vehicle->mileage }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Fin assurance</label>
                                <input type="date" name="insurance_expiry" class="form-control" value="{{ $vehicle->insurance_expiry?->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Date CT</label>
                                <input type="date" name="ct_date" class="form-control" value="{{ $vehicle->ct_date?->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Prochain CT</label>
                                <input type="date" name="next_ct_date" class="form-control" value="{{ $vehicle->next_ct_date?->format('Y-m-d') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea name="notes" class="form-control" rows="2">{{ $vehicle->notes }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Modal ajouter véhicule --}}
<div class="modal fade" id="addVehicleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-car-front-fill me-2"></i>Ajouter un véhicule</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('vehicles.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom / Surnom <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="Ex: Ma Golf, La moto…">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                            <select name="type" id="new_vehicle_type" class="form-select" required>
                                <option value="voiture">🚗 Voiture</option>
                                <option value="moto">🏍️ Moto</option>
                                <option value="autre">🚐 Autre</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Responsable</label>
                            <select name="user_id" class="form-select">
                                <option value="">-- Foyer</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Marque</label>
                            <input type="text" name="brand" class="form-control" placeholder="Volkswagen">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Modèle</label>
                            <input type="text" name="model" class="form-control" placeholder="Golf 7">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Année</label>
                            <input type="number" name="year" class="form-control" placeholder="2020" min="1900" max="2100">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Couleur</label>
                            <input type="text" name="color" class="form-control" placeholder="Bleu">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Plaque d'immat.</label>
                            <input type="text" name="plate" class="form-control" placeholder="AB-123-CD">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">VIN</label>
                            <input type="text" name="vin" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kilométrage</label>
                            <input type="number" name="mileage" class="form-control" placeholder="0" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Fin assurance</label>
                            <input type="date" name="insurance_expiry" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Date CT</label>
                            <input type="date" name="ct_date" id="new_ct_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Prochain CT <span class="text-muted fw-normal small">(auto)</span></label>
                            <input type="date" name="next_ct_date" id="new_next_ct_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
function autoNextCt(ctInput, typeSelect, nextCtInput) {
    if (!ctInput || !nextCtInput) return;
    ctInput.addEventListener('change', function () {
        if (!this.value) return;
        const years = typeSelect?.value === 'moto' ? 3 : 2;
        const next  = new Date(this.value);
        next.setFullYear(next.getFullYear() + years);
        const y = next.getFullYear();
        const m = String(next.getMonth() + 1).padStart(2, '0');
        const d = String(next.getDate()).padStart(2, '0');
        nextCtInput.value = `${y}-${m}-${d}`;
    });
}

// Modal création
autoNextCt(
    document.getElementById('new_ct_date'),
    document.getElementById('new_vehicle_type'),
    document.getElementById('new_next_ct_date')
);
</script>
@endpush
@endsection
