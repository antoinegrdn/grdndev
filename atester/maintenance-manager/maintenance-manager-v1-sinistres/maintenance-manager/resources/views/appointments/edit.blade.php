@extends('layouts.app')

@section('content')
<div class="mb-3">
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('appointments.show', $appointment) }}">&larr; Retour</a>
</div>

<h1 class="h4 mb-4">Modifier le rendez-vous</h1>

<div class="card p-4" style="max-width:640px">
  <form method="POST" action="{{ route('appointments.update', $appointment) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Titre <span class="text-danger">*</span></label>
      <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
             value="{{ old('title', $appointment->title) }}" required>
      @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label class="form-label">Entreprise</label>
        <select name="company_id" class="form-select @error('company_id') is-invalid @enderror">
          <option value="">— Aucune —</option>
          @foreach($companies as $c)
            <option value="{{ $c->id }}" @selected(old('company_id', $appointment->company_id) == $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
        @error('company_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Localisation (maison)</label>
        <select name="location_id" class="form-select @error('location_id') is-invalid @enderror">
          <option value="">— Aucune —</option>
          @foreach($locations as $loc)
            <option value="{{ $loc->id }}" @selected(old('location_id', $appointment->location_id) == $loc->id)>{{ $loc->name }}</option>
          @endforeach
        </select>
        @error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label class="form-label">Début <span class="text-danger">*</span></label>
        <input type="datetime-local" name="start_at"
               class="form-control @error('start_at') is-invalid @enderror"
               value="{{ old('start_at', $appointment->start_at->format('Y-m-d\TH:i')) }}" required>
        @error('start_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Fin</label>
        <input type="datetime-local" name="end_at"
               class="form-control @error('end_at') is-invalid @enderror"
               value="{{ old('end_at', $appointment->end_at?->format('Y-m-d\TH:i')) }}">
        @error('end_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Statut <span class="text-danger">*</span></label>
      <select name="status" class="form-select @error('status') is-invalid @enderror" required>
        @foreach($statuts as $val => $label)
          <option value="{{ $val }}" @selected(old('status', $appointment->status) === $val)>{{ $label }}</option>
        @endforeach
      </select>
      @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-4">
      <label class="form-label">Description / Notes</label>
      <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $appointment->description) }}</textarea>
      @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Enregistrer</button>
      <form method="POST" action="{{ route('appointments.destroy', $appointment) }}"
            onsubmit="return confirm('Supprimer ce rendez-vous ?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger">Supprimer</button>
      </form>
    </div>
  </form>
</div>
@endsection
