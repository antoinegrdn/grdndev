@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Créer un compteur</h1>

<form method="POST" action="{{ route('meters.store') }}" class="card p-3">
  @csrf

  <div class="row g-3">

    {{-- ✅ Localisation --}}
    <div class="col-md-12">
      <label class="form-label">Localisation *</label>
      <select class="form-select" name="location_id" required>
        <option value="">— Sélectionner une localisation —</option>
        @foreach($locations as $loc)
          <option value="{{ $loc->id }}" @selected(old('location_id')==$loc->id)>
            {{ $loc->name }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- Nom --}}
    <div class="col-md-6">
      <label class="form-label">Nom *</label>
      <input class="form-control" name="name" value="{{ old('name') }}" required placeholder="Compteur Eau Piscine">
    </div>

    {{-- Type --}}
    <div class="col-md-6">
      <label class="form-label">Type *</label>
      <select class="form-select" name="type" required>
        <option value="water" {{ old('type')==='water'?'selected':'' }}>Eau</option>
        <option value="electricity" {{ old('type')==='electricity'?'selected':'' }}>Électricité</option>
        <option value="gas" {{ old('type')==='gas'?'selected':'' }}>Gaz</option>
      </select>
    </div>

    {{-- Unité --}}
    <div class="col-md-4">
      <label class="form-label">Unité</label>
      <input class="form-control" name="unit" value="{{ old('unit') }}" placeholder="m³ / kWh">
    </div>

    {{-- Note localisation interne --}}
    <div class="col-md-8">
      <label class="form-label">Emplacement précis</label>
      <input class="form-control" name="location_note" value="{{ old('location_note') }}" placeholder="Local technique / Sous-sol / …">
    </div>

    {{-- Seuil --}}
    <div class="col-md-6">
      <label class="form-label">Seuil alerte “delta” (anomalie)</label>
      <input class="form-control" type="number" step="0.001" name="alert_delta_threshold" value="{{ old('alert_delta_threshold') }}" placeholder="Ex: 50">
      <div class="form-text">
        Si la consommation entre deux relevés dépasse ce seuil → affichage alerte.
      </div>
    </div>

    {{-- Actif --}}
    <div class="col-md-6 d-flex align-items-center">
      <div class="form-check mt-4">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
        <label class="form-check-label">Actif</label>
      </div>
    </div>

  </div>

  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-primary">Créer</button>
    <a class="btn btn-outline-secondary" href="{{ route('meters.index') }}">Annuler</a>
  </div>
</form>
@endsection
