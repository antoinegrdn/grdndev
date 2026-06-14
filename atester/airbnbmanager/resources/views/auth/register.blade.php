@extends('layouts.app')
@section('title', 'Inscription')
@section('content')
<div class="auth-card">
    <div class="row g-0">
        <div class="col-lg-5">
            <div class="auth-story">
                <div class="brand-mark">AO</div>
                <h1 class="h3 mb-3">Votre conciergerie mieux organisee</h1>
                <p class="mb-0">Une base SaaS simple pour presenter un outil credible a des proprietaires ou a une equipe terrain.</p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="p-4 p-lg-5">
            <div class="metric-label mb-2">Demarrage</div>
            <h2 class="h3 mb-1">Creer un compte</h2>
            <p class="text-muted mb-4">Le compte gratuit permet de gerer un premier bien.</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input class="form-control" name="email" value="{{ old('email') }}" type="email" required></div>
                <div class="mb-3"><label class="form-label">Mot de passe</label><input class="form-control" name="password" type="password" required></div>
                <div class="mb-3"><label class="form-label">Confirmation</label><input class="form-control" name="password_confirmation" type="password" required></div>
                <button class="btn btn-primary w-100">Demarrer</button>
            </form>
            <a class="text-center mt-3 d-block" href="{{ route('login') }}">Deja inscrit ?</a>
            </div>
        </div>
    </div>
</div>
@endsection
