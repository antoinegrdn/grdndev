@extends('layouts.guest')
@section('title', 'Inscription')

@section('content')
<h5 class="fw-bold mb-4">Créer un compte</h5>

@if($errors->any())
    <div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}</div>
@endif

<form action="{{ route('register') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold">Nom</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
        <div class="form-text">8 caractères minimum</div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button class="btn btn-primary w-100 fw-semibold">Créer mon compte</button>
</form>
<hr class="my-3">
<p class="text-center text-muted small mb-0">
    Déjà un compte ? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Se connecter</a>
</p>
@endsection
