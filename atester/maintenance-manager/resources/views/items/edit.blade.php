@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Modifier l’article</h1>

<form method="POST" action="{{ route('items.update', $item) }}" class="card p-3">
  @csrf
  @method('PUT')

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nom *</label>
      <input class="form-control" name="name" value="{{ old('name', $item->name) }}" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">SKU (optionnel)</label>
      <input class="form-control" name="sku" value="{{ old('sku', $item->sku) }}" placeholder="REF-001">
    </div>

    <div class="col-md-4">
      <label class="form-label">Unité *</label>
      <input class="form-control" name="unit" value="{{ old('unit', $item->unit) }}" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">Catégorie</label>
      <input class="form-control" name="category" value="{{ old('category', $item->category) }}">
    </div>

    <div class="col-md-4">
      <label class="form-label">Seuil bas par défaut</label>
      <input class="form-control" type="number" step="0.001" name="default_low_stock_threshold"
             value="{{ old('default_low_stock_threshold', $item->default_low_stock_threshold) }}">
    </div>
  </div>

  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-primary">Sauvegarder</button>
    <a class="btn btn-outline-secondary" href="{{ route('items.index') }}">Retour</a>
  </div>
</form>
@endsection
