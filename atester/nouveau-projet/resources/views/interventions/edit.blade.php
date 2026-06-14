@extends('layouts.app')
@section('title', 'Modifier l\'intervention')

@section('page-title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('interventions.index') }}" class="text-decoration-none">Interventions</a></li>
            <li class="breadcrumb-item"><a href="{{ route('interventions.show', $intervention) }}" class="text-decoration-none">{{ $intervention->reference ?? '#'.$intervention->id }}</a></li>
            <li class="breadcrumb-item active">Modifier</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="mf-card">
            <div class="mf-card-header">
                <h5 class="fw-bold mb-0">Modifier l'intervention</h5>
                @can('delete', $intervention)
                    <form action="{{ route('interventions.destroy', $intervention) }}" method="POST" onsubmit="return confirm('Supprimer cette intervention ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Supprimer</button>
                    </form>
                @endcan
            </div>
            <div class="mf-card-body">
                <form action="{{ route('interventions.update', $intervention) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Titre <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $intervention->title) }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Client</label>
                            <select name="client_id" class="form-select">
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}" {{ $intervention->client_id == $c->id ? 'selected' : '' }}>{{ $c->company_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Technicien</label>
                            <select name="technician_id" class="form-select">
                                <option value="">— Non assigné —</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ $intervention->technician_id == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                @foreach(['en_attente'=>'En attente','en_cours'=>'En cours','termine'=>'Terminé','annule'=>'Annulé','urgent'=>'Urgent'] as $val=>$label)
                                    <option value="{{ $val }}" {{ $intervention->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Priorité</label>
                            <select name="priority" class="form-select">
                                @foreach(['basse'=>'Basse','normale'=>'Normale','haute'=>'Haute','critique'=>'Critique'] as $val=>$label)
                                    <option value="{{ $val }}" {{ $intervention->priority === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date planifiée</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control"
                                   value="{{ $intervention->scheduled_at?->format('Y-m-d\TH:i') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Lieu</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location', $intervention->location) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $intervention->description) }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                        <a href="{{ route('interventions.show', $intervention) }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
