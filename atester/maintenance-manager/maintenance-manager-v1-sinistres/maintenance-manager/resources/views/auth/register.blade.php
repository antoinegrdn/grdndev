@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h1 class="h4 mb-3">Créer un compte</h1>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nom de votre structure *</label>
          <input class="form-control" name="organization_name" value="{{ old('organization_name') }}" required placeholder="Ex: Résidence Les Pins, Hôtel Bellevue...">
        </div>

        <hr>

        <div class="mb-3">
          <label class="form-label">Nom & prénom *</label>
          <input class="form-control" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Téléphone *</label>
          <input class="form-control" name="phone" value="{{ old('phone') }}" required>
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
