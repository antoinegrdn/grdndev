@extends('layouts.guest')
@section('title', 'Nouveau mot de passe')

@section('content')
<div class="text-center mb-4">
    <div class="mb-3" style="font-size:2.5rem">🔒</div>
    <h5 class="fw-bold mb-1">Nouveau mot de passe</h5>
    <p class="text-muted small">Choisissez un mot de passe sécurisé d'au moins 8 caractères.</p>
</div>

@if($errors->any())
    <div class="alert alert-danger py-2 mb-3">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}
    </div>
@endif

<form action="{{ route('password.update') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ $email }}" required readonly>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Nouveau mot de passe</label>
        <input type="password" name="password" class="form-control" required autofocus
               placeholder="8 caractères minimum" minlength="8">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" class="form-control" required
               placeholder="Répéter le mot de passe">
    </div>
    <button class="btn btn-primary w-100 fw-semibold">
        <i class="bi bi-check-lg me-2"></i>Réinitialiser le mot de passe
    </button>
</form>

<hr class="my-3">
<p class="text-center text-muted small mb-0">
    <a href="{{ route('login') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
    </a>
</p>
@endsection
