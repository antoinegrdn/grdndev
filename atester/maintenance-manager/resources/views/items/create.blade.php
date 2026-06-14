@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Créer un article</h1>

<form method="POST" action="{{ route('items.store') }}" class="card p-3">
  @csrf

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nom *</label>
      <input class="form-control" name="name" value="{{ old('name') }}" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">SKU (optionnel)</label>
      <input class="form-control" name="sku" value="{{ old('sku') }}" placeholder="REF-001">
      <div class="form-text">Si tu utilises des SKUs, ils doivent être uniques par structure.</div>
    </div>

    <div class="col-md-4">
      <label class="form-label">Unité *</label>
      <input class="form-control" name="unit" value="{{ old('unit','pcs') }}" required>
      <div class="form-text">Ex: pcs, L, kg, m…</div>
    </div>

    <div class="col-md-4">
      <label class="form-label">Catégorie</label>
      <input class="form-control" name="category" value="{{ old('category') }}" placeholder="Électricité / Plomberie…">
    </div>

    <div class="col-md-4">
      <label class="form-label">Seuil bas par défaut</label>
      <input class="form-control" type="number" step="0.001" name="default_low_stock_threshold"
             value="{{ old('default_low_stock_threshold') }}" placeholder="Ex: 5">
      <div class="form-text">Optionnel : seuil appliqué si aucun seuil spécifique n’est défini par stock.</div>
    </div>
  </div>

  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-primary">Créer</button>
    <a class="btn btn-outline-secondary" href="{{ route('items.index') }}">Annuler</a>
  </div>
</form>
@endsection
