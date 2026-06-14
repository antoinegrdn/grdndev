@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h1 class="h4 mb-3">Créer un compte</h1>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nom de la structure *</label>
          <input class="form-control" name="org_name" value="{{ old('org_name') }}" required placeholder="Résidence… / Hôtel… / PME…">
        </div>

        <div class="mb-3">
          <label class="form-label">Type (optionnel)</label>
          <select class="form-select" name="org_type">
            <option value="">—</option>
            <option value="residence">Résidence</option>
            <option value="hotel">Hôtel</option>
            <option value="pme">PME</option>
            <option value="school">École</option>
          </select>
        </div>

        <hr>

        <div class="mb-3">
          <label class="form-label">Votre nom *</label>
          <input class="form-control" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email *</label>
          <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Mot de passe *</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirmation *</label>
            <input type="password" class="form-control" name="password_confirmation" required>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
          <a class="text-decoration-none" href="{{ route('login') }}">J’ai déjà un compte</a>
          <button class="btn btn-primary">Créer</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
