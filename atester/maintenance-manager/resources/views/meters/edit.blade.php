@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Modifier le compteur</h1>

<form method="POST" action="{{ route('meters.update', $meter) }}" class="card p-3">
  @csrf
  @method('PUT')

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nom *</label>
      <input class="form-control" name="name" value="{{ old('name',$meter->name) }}" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Type *</label>
      <select class="form-select" name="type" required>
        <option value="water" {{ old('type',$meter->type)==='water'?'selected':'' }}>Eau</option>
        <option value="electricity" {{ old('type',$meter->type)==='electricity'?'selected':'' }}>Électricité</option>
        <option value="gas" {{ old('type',$meter->type)==='gas'?'selected':'' }}>Gaz</option>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Unité</label>
      <input class="form-control" name="unit" value="{{ old('unit',$meter->unit) }}">
    </div>

    <div class="col-md-8">
      <label class="form-label">Localisation</label>
      <input class="form-control" name="location_note" value="{{ old('location_note',$meter->location_note) }}">
    </div>

    <div class="col-md-6">
      <label class="form-label">Seuil alerte “delta”</label>
      <input class="form-control" type="number" step="0.001" name="alert_delta_threshold"
             value="{{ old('alert_delta_threshold',$meter->alert_delta_threshold) }}">
    </div>

    <div class="col-md-6 d-flex align-items-center">
      <div class="form-check mt-4">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active',$meter->is_active) ? 'checked' : '' }}>
        <label class="form-check-label">Actif</label>
      </div>
    </div>
  </div>

  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-primary">Sauvegarder</button>
    <a class="btn btn-outline-secondary" href="{{ route('meters.index') }}">Retour</a>
  </div>
</form>
@endsection
