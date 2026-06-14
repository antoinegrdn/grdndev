@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h1 class="h4 mb-1">Rejoindre {{ $invitation->organization->name }}</h1>
      <p class="text-muted small mb-3">Créez votre compte pour accéder à la structure.</p>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form method="POST" action="{{ route('invitations.register', $invitation->token) }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input class="form-control" value="{{ $invitation->email }}" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Nom & prénom *</label>
          <input class="form-control" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Téléphone *</label>
          <input class="form-control" name="phone" value="{{ old('phone') }}" required>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label">Mot de passe *</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirmation *</label>
            <input type="password" class="form-control" name="password_confirmation" required>
          </div>
        </div>

        <button class="btn btn-primary w-100">Créer mon compte</button>
      </form>
    </div>
  </div>
</div>
@endsection
