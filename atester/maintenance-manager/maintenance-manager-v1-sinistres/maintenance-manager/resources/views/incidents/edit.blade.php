@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Modifier le sinistre {{ $incident->ref }}</h1>

<div class="card p-4">
  <form method="POST" action="{{ route('incidents.update', $incident) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Localisation *</label>
      <select class="form-select" name="location_id" required>
        @foreach($locations as $loc)
          <option value="{{ $loc->id }}" @selected((int)old('location_id', $incident->location_id) === (int)$loc->id)>{{ $loc->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Zone / emplacement *</label>
      <input class="form-control" name="zone" value="{{ old('zone', $incident->zone) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Remarques</label>
      <textarea class="form-control" name="remarks" rows="4">{{ old('remarks', $incident->remarks) }}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Ajouter des photos (max 6)</label>
      <input class="form-control" type="file" name="photos[]" multiple accept="image/*">
      <div class="form-text">Les photos existantes sont conservées (V1).</div>
    </div>

    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="{{ route('incidents.show', $incident) }}">Retour</a>
      <button class="btn btn-primary">Enregistrer</button>
    </div>
  </form>
</div>
@endsection
