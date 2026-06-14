@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Modifier le stock</h1>
<form method="POST" action="{{ route('warehouses.update',$warehouse) }}" class="card p-3">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">Nom</label>
    <input class="form-control" name="name" value="{{ old('name',$warehouse->name) }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Note / localisation</label>
    <input class="form-control" name="location_note" value="{{ old('location_note',$warehouse->location_note) }}">
  </div>
  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active',$warehouse->is_active) ? 'checked' : '' }}>
    <label class="form-check-label">Actif</label>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-primary">Sauvegarder</button>
    <a class="btn btn-outline-secondary" href="{{ route('warehouses.index') }}">Retour</a>
  </div>
</form>
@endsection
