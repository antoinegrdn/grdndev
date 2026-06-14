@extends('layouts.app')
@section('title', 'Santé')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-heart-pulse me-2 text-danger"></i>Santé familiale</h4>
        <p class="text-muted mb-0">Fiches santé, vaccinations et médecins</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
            <i class="bi bi-person-plus me-1"></i>Médecin
        </button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRecordModal">
            <i class="bi bi-plus-lg me-1"></i>Fiche santé
        </button>
    </div>
</div>

<div class="row g-4">
    {{-- Fiches santé --}}
    <div class="col-lg-8">
        <h6 class="fw-semibold text-muted text-uppercase mb-3" style="font-size:.75rem;letter-spacing:1px">
            <i class="bi bi-person-vcard me-2"></i>Fiches santé ({{ $records->count() }})
        </h6>

        @forelse($records as $record)
        @php $age = $record->birth_date ? \Carbon\Carbon::parse($record->birth_date)->age : null; @endphp
        <div class="card mb-3">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center fw-bold"
                         style="width:42px;height:42px;font-size:1rem">
                        {{ strtoupper(substr($record->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $record->user->name }}</div>
                        @if($age)
                            <div class="text-muted small">{{ $age }} ans · {{ \Carbon\Carbon::parse($record->birth_date)->isoFormat('D MMM YYYY') }}</div>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    @if($record->blood_type)
                        <span class="badge bg-danger bg-opacity-10 text-danger">🩸 {{ $record->blood_type }}</span>
                    @endif
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editRecord{{ $record->id }}Modal">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#addVaccination{{ $record->id }}Modal">
                        <i class="bi bi-plus"></i> Vaccin
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    @if($record->allergies)
                    <div class="col-md-4">
                        <div class="text-muted small fw-semibold mb-1"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Allergies</div>
                        <div class="small">{{ $record->allergies }}</div>
                    </div>
                    @endif
                    @if($record->chronic_conditions)
                    <div class="col-md-4">
                        <div class="text-muted small fw-semibold mb-1"><i class="bi bi-activity text-danger me-1"></i>Maladies chroniques</div>
                        <div class="small">{{ $record->chronic_conditions }}</div>
                    </div>
                    @endif
                    @if($record->current_medications)
                    <div class="col-md-4">
                        <div class="text-muted small fw-semibold mb-1"><i class="bi bi-capsule text-primary me-1"></i>Médicaments</div>
                        <div class="small">{{ $record->current_medications }}</div>
                    </div>
                    @endif
                    @if($record->social_security)
                    <div class="col-md-4">
                        <div class="text-muted small fw-semibold mb-1"><i class="bi bi-card-text me-1"></i>Sécurité sociale</div>
                        <div class="small">{{ $record->social_security }}</div>
                    </div>
                    @endif
                    @if($record->mutual_insurance)
                    <div class="col-md-4">
                        <div class="text-muted small fw-semibold mb-1"><i class="bi bi-shield-check me-1"></i>Mutuelle</div>
                        <div class="small">{{ $record->mutual_insurance }}</div>
                    </div>
                    @endif
                </div>

                {{-- Vaccinations --}}
                @if($record->vaccinations->count() > 0)
                <div class="mt-3 border-top pt-3">
                    <div class="fw-semibold small mb-2"><i class="bi bi-plus-circle me-2 text-success"></i>Vaccinations ({{ $record->vaccinations->count() }})</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($record->vaccinations as $vac)
                        <div class="d-flex align-items-center gap-2 bg-light rounded px-3 py-1">
                            <div>
                                <div class="small fw-semibold">{{ $vac->name }}</div>
                                <div class="text-muted" style="font-size:.72rem">{{ \Carbon\Carbon::parse($vac->date)->isoFormat('D MMM YYYY') }}</div>
                            </div>
                            <form action="{{ route('health.vaccinations.destroy', $vac) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm p-0 text-danger border-0 bg-transparent"><i class="bi bi-x-circle"></i></button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Modal modifier fiche --}}
        <div class="modal fade" id="editRecord{{ $record->id }}Modal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Fiche santé – {{ $record->user->name }}</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('health.records.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $record->user_id }}">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Date de naissance</label>
                                    <input type="date" name="birth_date" class="form-control" value="{{ $record->birth_date?->format('Y-m-d') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Groupe sanguin</label>
                                    <select name="blood_type" class="form-select">
                                        <option value="">--</option>
                                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                            <option value="{{ $bt }}" {{ $record->blood_type === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">N° Sécu</label>
                                    <input type="text" name="social_security" class="form-control" value="{{ $record->social_security }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Allergies</label>
                                    <textarea name="allergies" class="form-control" rows="2">{{ $record->allergies }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Maladies chroniques</label>
                                    <textarea name="chronic_conditions" class="form-control" rows="2">{{ $record->chronic_conditions }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Médicaments en cours</label>
                                    <textarea name="current_medications" class="form-control" rows="2">{{ $record->current_medications }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Mutuelle</label>
                                    <input type="text" name="mutual_insurance" class="form-control" value="{{ $record->mutual_insurance }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Notes</label>
                                    <textarea name="notes" class="form-control" rows="2">{{ $record->notes }}</textarea>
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

        {{-- Modal ajouter vaccination --}}
        <div class="modal fade" id="addVaccination{{ $record->id }}Modal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Ajouter vaccination – {{ $record->user->name }}</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('health.vaccinations.store', $record) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Vaccin <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required placeholder="Ex: Grippe, Covid-19, ROR…">
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                                    <input type="date" name="date" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Prochain rappel</label>
                                    <input type="date" name="next_date" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">N° de lot</label>
                                <input type="text" name="lot" class="form-control" placeholder="Optionnel">
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea name="notes" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                            <button class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-person-x display-4 d-block mb-3"></i>
                <p class="mb-2">Aucune fiche santé créée</p>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRecordModal">
                    Créer une fiche
                </button>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Sidebar médecins --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-hospital me-2"></i>Médecins ({{ $doctors->count() }})</h6>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="card-body p-0">
                @forelse($doctors as $doctor)
                <div class="d-flex align-items-start gap-3 p-3 border-bottom">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary" style="width:40px;height:40px;border-radius:10px;font-size:1.2rem;flex-shrink:0">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $doctor->name }}</div>
                        <div class="text-muted" style="font-size:.78rem">{{ $doctor->specialty }}</div>
                        @if($doctor->phone)
                            <a href="tel:{{ $doctor->phone }}" class="text-muted small"><i class="bi bi-telephone me-1"></i>{{ $doctor->phone }}</a>
                        @endif
                        @if($doctor->city)
                            <div class="text-muted" style="font-size:.75rem"><i class="bi bi-geo-alt me-1"></i>{{ $doctor->city }}</div>
                        @endif
                        @if($doctor->is_family_doctor)
                            <span class="badge bg-primary bg-opacity-10 text-primary mt-1" style="font-size:.68rem">Médecin traitant</span>
                        @endif
                    </div>
                    <form action="{{ route('health.doctors.destroy', $doctor) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @empty
                <div class="p-4 text-center text-muted small">
                    <i class="bi bi-hospital display-6 d-block mb-2"></i>
                    Aucun médecin enregistré
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Modal créer fiche santé --}}
<div class="modal fade" id="addRecordModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-vcard me-2"></i>Nouvelle fiche santé</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('health.records.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Membre <span class="text-danger">*</span></label>
                            <select name="user_id" class="form-select" required>
                                <option value="">Choisir un membre…</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Date de naissance</label>
                            <input type="date" name="birth_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Groupe sanguin</label>
                            <select name="blood_type" class="form-select">
                                <option value="">--</option>
                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                    <option value="{{ $bt }}">{{ $bt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">N° Sécu</label>
                            <input type="text" name="social_security" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Allergies</label>
                            <textarea name="allergies" class="form-control" rows="2" placeholder="Pénicilline, arachides…"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Maladies chroniques</label>
                            <textarea name="chronic_conditions" class="form-control" rows="2" placeholder="Diabète, asthme…"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Médicaments en cours</label>
                            <textarea name="current_medications" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mutuelle</label>
                            <input type="text" name="mutual_insurance" class="form-control" placeholder="Nom de la mutuelle">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Créer la fiche</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal ajouter médecin --}}
<div class="modal fade" id="addDoctorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Ajouter un médecin</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('health.doctors.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Dr. Dupont">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Spécialité <span class="text-danger">*</span></label>
                        <input type="text" name="specialty" class="form-control" required placeholder="Médecin généraliste, Pédiatre…">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="text" name="phone" class="form-control" placeholder="01 23 45 67 89">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Ville</label>
                            <input type="text" name="city" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="address" class="form-control">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_family_doctor" value="1" id="isFamilyDoctor">
                        <label class="form-check-label" for="isFamilyDoctor">Médecin traitant</label>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
