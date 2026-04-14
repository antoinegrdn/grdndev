@extends('layouts.app')
@section('title', 'Modifier document')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('documents.show', $document) }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Modifier le document</h4>
</div>

<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-body p-4">
<form action="{{ route('documents.update', $document) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="form-label fw-semibold">Titre</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $document->title) }}" required>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Catégorie</label>
            <select name="category" class="form-select" required>
                @foreach(['administratif'=>'📋 Administratif','sante'=>'❤️ Santé','logement'=>'🏠 Logement','travail'=>'💼 Travail','enfants'=>'👦 Enfants','autre'=>'📄 Autre'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('category', $document->category) === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Date d'expiration</label>
            <input type="date" name="expiry_date" class="form-control"
                   value="{{ old('expiry_date', $document->expiry_date?->format('Y-m-d')) }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Tags</label>
        <input type="text" name="tags" class="form-control" value="{{ old('tags', $document->tags) }}" placeholder="séparés par virgule">
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Notes</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $document->notes) }}</textarea>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Enregistrer</button>
        <a href="{{ route('documents.show', $document) }}" class="btn btn-light">Annuler</a>
    </div>
</form>
</div>
</div>
</div>
</div>
@endsection
