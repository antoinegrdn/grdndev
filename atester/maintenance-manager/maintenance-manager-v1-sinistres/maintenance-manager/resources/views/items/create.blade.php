@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 mb-0">Créer un article</h1>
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

<form method="POST" action="{{ route('items.store') }}" class="card p-3">
  @csrf

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nom *</label>
      <input class="form-control" name="name" value="{{ old('name') }}" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Référence (optionnel)</label>
      <input class="form-control" name="reference" value="{{ old('reference') }}" placeholder="REF-001">
      <div class="form-text">Ex : CAN-ALU-33, SAC-PLAST-50…</div>
    </div>

    <div class="col-md-4">
      <label class="form-label">Unité *</label>
      <input class="form-control" name="unit" value="{{ old('unit','Pack') }}" required>
      <div class="form-text">Ex: pcs, L, kg, m…</div>
    </div>

    <div class="col-md-4">
      <label class="form-label">Catégorie</label>
      <input class="form-control" name="category" value="{{ old('category', '') }}" placeholder="Plastique / Verre / Alu / Canette…">
    </div>

    <div class="col-md-4">
      <label class="form-label">Stock minimum</label>
      <input class="form-control" type="number" min="0" step="1" name="min_stock" value="{{ old('min_stock', 0) }}">
      <div class="form-text">Alerte si stock total &lt; minimum.</div>
    </div>

    {{-- ✅ Stocks autorisés (pivot warehouse_item) --}}
    <div class="col-12">
      <label class="form-label">Stocks autorisés *</label>
      <select name="warehouse_ids[]" class="form-select" multiple required>
        @foreach($warehouses as $w)
          <option value="{{ $w->id }}" @selected(in_array($w->id, old('warehouse_ids', [])))>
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
    <button class="btn btn-primary">Créer</button>
    <a class="btn btn-outline-secondary" href="{{ route('items.index') }}">Annuler</a>
  </div>
</form>
@endsection