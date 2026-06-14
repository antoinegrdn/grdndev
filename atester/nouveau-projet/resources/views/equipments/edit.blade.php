@extends('layouts.app')
@section('title', 'Modifier ' . $equipment->name)

@section('page-title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('equipements.index') }}" class="text-decoration-none">Équipements</a></li>
            <li class="breadcrumb-item active">Modifier</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mf-card">
            <div class="mf-card-header">
                <h5 class="fw-bold mb-0">Modifier l'équipement</h5>
                @can('delete', $equipment)
                    <form action="{{ route('equipements.destroy', $equipment) }}" method="POST" onsubmit="return confirm('Supprimer cet équipement ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Supprimer</button>
                    </form>
                @endcan
            </div>
            <div class="mf-card-body">
                <form action="{{ route('equipements.update', $equipment) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Client <span class="text-danger">*</span></label>
                            <select name="client_id" class="form-select" required>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}" {{ $equipment->client_id == $c->id ? 'selected' : '' }}>{{ $c->company_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                @foreach(['operational'=>'Opérationnel','maintenance'=>'En maintenance','defective'=>'Défaillant','retired'=>'Retiré'] as $val=>$label)
                                    <option value="{{ $val }}" {{ $equipment->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $equipment->name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                @foreach(['pompe'=>'Pompe','climatisation'=>'Climatisation','chaudiere'=>'Chaudière','filtre_piscine'=>'Filtre piscine','electrique'=>'Électrique','autre'=>'Autre'] as $val=>$label)
                                    <option value="{{ $val }}" {{ $equipment->type === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Marque</label>
                            <input type="text" name="brand" class="form-control" value="{{ old('brand', $equipment->brand) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Modèle</label>
                            <input type="text" name="model" class="form-control" value="{{ old('model', $equipment->model) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">N° de série</label>
                            <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number', $equipment->serial_number) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Installation</label>
                            <input type="date" name="installation_date" class="form-control" value="{{ $equipment->installation_date?->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fin de garantie</label>
                            <input type="date" name="warranty_expires" class="form-control" value="{{ $equipment->warranty_expires?->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Prochaine maintenance</label>
                            <input type="date" name="next_maintenance" class="form-control" value="{{ $equipment->next_maintenance?->format('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $equipment->notes) }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                        <a href="{{ route('equipements.show', $equipment) }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
