@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 mb-0">Modifier l’article</h1>
  <a class="btn btn-outline-secondary" href="{{ route('items.index') }}">← Articles</a>
</div>

@if($errors->any())
  <div class="alert alert-danger">
    <div class="fw-semibold mb-2">Corrige les erreurs ci-dessous :</div>
    <ul class="mb-0">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('items.update', $item) }}" class="card p-3">
  @csrf
  @method('PUT')

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nom *</label>
      <input class="form-control" name="name" value="{{ old('name', $item->name) }}" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Référence (optionnel)</label>
      <input class="form-control" name="reference" value="{{ old('reference', $item->reference) }}" placeholder="REF-001">
    </div>

    <div class="col-md-4">
      <label class="form-label">Unité *</label>
      <input class="form-control" name="unit" value="{{ old('unit', $item->unit) }}" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">Catégorie</label>
      <input class="form-control" name="category" value="{{ old('category', $item->category ?? '') }}" placeholder="Plastique / Verre / Alu / Canette…">
    </div>

    <div class="col-md-4">
      <label class="form-label">Stock minimum</label>
      <input class="form-control" type="number" min="0" step="1" name="min_stock" value="{{ old('min_stock', $item->min_stock ?? 0) }}">
    </div>

    {{-- ✅ Stocks autorisés (pivot warehouse_item) --}}
    <div class="col-12">
      <label class="form-label">Stocks autorisés *</label>

      @php
        // Priorité à old() si erreur de validation, sinon on utilise les stocks existants
        $selected = old('warehouse_ids', $selectedWarehouses ?? []);
      @endphp

      <select name="warehouse_ids[]" class="form-select" multiple required>
        @foreach($warehouses as $w)
          <option value="{{ $w->id }}" @selected(in_array($w->id, $selected))>
            {{ $w->name }}
          </option>
        @endforeach
      </select>

      <div class="form-text">
        Maintiens Ctrl (Windows) / Cmd (Mac) pour sélectionner plusieurs stocks.
      </div>
      @error('warehouse_ids')<div class="text-danger small">{{ $message }}</div>@enderror
      @error('warehouse_ids.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-primary">Sauvegarder</button>
    <a class="btn btn-outline-secondary" href="{{ route('items.index') }}">Retour</a>
  </div>
</form>
@endsection