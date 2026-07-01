@extends('layouts.guest')
@section('title', 'Mot de passe oublié')

@section('content')
<div class="text-center mb-4">
    <div class="mb-3" style="font-size:2.5rem">🔑</div>
    <h5 class="fw-bold mb-1">Mot de passe oublié ?</h5>
    <p class="text-muted small">Entrez votre email, nous vous enverrons un lien de réinitialisation.</p>
</div>

@if(session('success'))
    <div class="alert alert-success py-2 mb-3">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger py-2 mb-3">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}
    </div>
@endif

<form action="{{ route('password.email') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold">Adresse email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}"
               required autofocus placeholder="votre@email.com">
    </div>
    <button class="btn btn-primary w-100 fw-semibold">
        <i class="bi bi-send me-2"></i>Envoyer le lien de réinitialisation
    </button>
</form>

<hr class="my-3">
<p class="text-center text-muted small mb-0">
    <a href="{{ route('login') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
    </a>
</p>
@endsection
