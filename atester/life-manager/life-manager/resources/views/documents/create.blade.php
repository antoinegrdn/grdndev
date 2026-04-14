@extends('layouts.app')
@section('title', 'Nouveau document')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('documents.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h4 class="fw-bold mb-0">Nouveau document</h4>
        <p class="text-muted mb-0 small">Ajoutez un document à votre foyer</p>
    </div>
</div>

<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-body p-4">
<form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title') }}" placeholder="Ex: Facture EDF janvier 2024" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                @foreach(['administratif'=>'📋 Administratif','sante'=>'❤️ Santé','logement'=>'🏠 Logement','travail'=>'💼 Travail','enfants'=>'👦 Enfants','autre'=>'📄 Autre'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('category') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Date d'expiration</label>
            <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date') }}">
            <div class="form-text">Optionnel — pour les assurances, cartes, etc.</div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Fichier <span class="text-danger">*</span></label>
        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" required
               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
        <div class="form-text">PDF, images, Word, Excel — max 20 Mo</div>
        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Tags</label>
        <input type="text" name="tags" class="form-control" value="{{ old('tags') }}"
               placeholder="edf, électricité, janvier (séparés par virgule)">
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Notes</label>
        <textarea name="notes" class="form-control" rows="3" placeholder="Notes ou description...">{{ old('notes') }}</textarea>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Enregistrer</button>
        <a href="{{ route('documents.index') }}" class="btn btn-light">Annuler</a>
    </div>
</form>
</div>
</div>
</div>
</div>
@endsection
