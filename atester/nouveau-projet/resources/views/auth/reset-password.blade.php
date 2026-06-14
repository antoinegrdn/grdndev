@extends('layouts.guest')
@section('title', 'Nouveau mot de passe')
@section('content')
<div class="mf-auth-card">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Nouveau mot de passe</h2>
        <p class="text-muted small">Choisissez un nouveau mot de passe sécurisé.</p>
    </div>
    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $email ?? '') }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Nouveau mot de passe</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="8 caractères minimum" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-shield-check me-1"></i> Réinitialiser le mot de passe
        </button>
    </form>
</div>
@endsection
