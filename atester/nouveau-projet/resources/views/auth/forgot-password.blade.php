@extends('layouts.guest')
@section('title', 'Mot de passe oublié')
@section('content')
<div class="mf-auth-card">
    <div class="mb-4">
        <a href="{{ route('login') }}" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Retour</a>
        <h2 class="fw-bold mt-3 mb-1">Mot de passe oublié ?</h2>
        <p class="text-muted small">Entrez votre email et nous vous enverrons un lien de réinitialisation.</p>
    </div>
    @if(session('status'))
        <div class="alert alert-success small d-flex gap-2 align-items-center">
            <i class="bi bi-check-circle-fill text-success"></i>{{ session('status') }}
        </div>
    @endif
    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="vous@entreprise.fr" autofocus required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-envelope me-1"></i> Envoyer le lien
        </button>
    </form>
</div>
@endsection
