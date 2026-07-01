@extends('layouts.guest')
@section('title', 'Connexion')

@section('content')
<h5 class="fw-bold mb-4">Connexion</h5>

@if($errors->any())
    <div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}</div>
@endif

<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>
    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-semibold mb-0">Mot de passe</label>
            <a href="{{ route('password.request') }}" class="text-muted small text-decoration-none">Mot de passe oublié ?</a>
        </div>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">Se souvenir de moi</label>
    </div>
    <button class="btn btn-primary w-100 fw-semibold">Se connecter</button>
</form>
<hr class="my-3">
<p class="text-center text-muted small mb-0">
    Pas encore de compte ? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Créer un compte</a>
</p>
@endsection
