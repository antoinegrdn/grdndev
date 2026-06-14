@extends('layouts.app')
@section('title', 'Nouvelle intervention')

@section('page-title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('interventions.index') }}" class="text-decoration-none">Interventions</a></li>
            <li class="breadcrumb-item active">Nouvelle</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="mf-card">
            <div class="mf-card-header">
                <h5 class="fw-bold mb-0">Nouvelle intervention</h5>
            </div>
            <div class="mf-card-body">
                <form action="{{ route('interventions.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Titre de l'intervention <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}" placeholder="ex : Entretien pompe à chaleur" autofocus required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Client <span class="text-danger">*</span></label>
                            @if($selectedClient)
                                <input type="text" id="clientSearch" class="form-control" value="{{ $selectedClient->company_name }}" readonly>
                                <input type="hidden" id="client_id" name="client_id" value="{{ $selectedClient->id }}">
                            @else
                                <div class="position-relative">
                                    <input type="text" id="clientSearch" class="form-control @error('client_id') is-invalid @enderror"
                                           placeholder="Rechercher un client..." autocomplete="off">
                                    <input type="hidden" id="client_id" name="client_id" value="{{ old('client_id') }}" required>
                                    <div id="clientResults" class="dropdown-menu w-100" style="max-height:200px;overflow-y:auto;"></div>
                                </div>
                                @error('client_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            @endif
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Technicien assigné</label>
                            <select name="technician_id" class="form-select">
                                <option value="">— Non assigné —</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ old('technician_id') == $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                @foreach(['en_attente' => 'En attente','en_cours' => 'En cours','urgent' => 'Urgent'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('status','en_attente') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Priorité</label>
                            <select name="priority" class="form-select">
                                @foreach(['basse' => 'Basse','normale' => 'Normale','haute' => 'Haute','critique' => 'Critique'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('priority','normale') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Date et heure planifiée</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control"
                                   value="{{ old('scheduled_at') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Lieu / Adresse</label>
                            <input type="text" name="location" class="form-control"
                                   value="{{ old('location') }}" placeholder="Adresse de l'intervention">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                      placeholder="Décrivez l'intervention à effectuer...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Créer l'intervention
                        </button>
                        <a href="{{ route('interventions.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    initClientSearch('clientSearch', 'clientResults', 'client_id');
});
</script>
@endpush
