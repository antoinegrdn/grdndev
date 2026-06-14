@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<div class="auth-card">
    <div class="row g-0">
        <div class="col-lg-5">
            <div class="auth-story">
                <div class="brand-mark">AO</div>
                <h1 class="h3 mb-3">AIRBNB OPS MANAGER</h1>
                <p class="mb-0">Pilotez les logements, les arrivees, les taches terrain et les incidents depuis un espace clair, rapide et professionnel.</p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="p-4 p-lg-5">
            <div class="metric-label mb-2">Espace client</div>
            <h2 class="h3 mb-1">Connexion</h2>
            <p class="text-muted mb-4">Accedez a votre tableau de bord operationnel.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Email</label><input class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" type="email" required autofocus>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label">Mot de passe</label><input class="form-control" name="password" type="password" required></div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Se souvenir de moi</label></div>
                <button class="btn btn-primary w-100">Se connecter</button>
            </form>
            <a class="text-center mt-3 d-block" href="{{ route('register') }}">Creer un compte</a>
            </div>
        </div>
    </div>
</div>
@endsection
