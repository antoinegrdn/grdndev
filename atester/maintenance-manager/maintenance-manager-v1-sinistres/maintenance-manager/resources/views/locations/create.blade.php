@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Nouvelle localisation</h1>

<div class="card p-4">
  <form method="POST" action="{{ route('locations.store') }}">
    @csrf

    <div class="mb-3">
      <label class="form-label">Nom *</label>
      <input class="form-control" name="name" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Adresse</label>
      <input class="form-control" name="address" value="{{ old('address') }}">
    </div>

    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="{{ route('locations.index') }}">Retour</a>
      <button class="btn btn-primary">Créer</button>
    </div>
  </form>
</div>
@endsection
