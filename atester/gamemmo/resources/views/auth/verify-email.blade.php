@extends('layouts.guest')
@section('title', 'Vérifier votre email')

@section('content')
<div class="text-center mb-4">
    <div class="mb-3" style="font-size:2.8rem">📧</div>
    <h5 class="fw-bold mb-1">Vérifiez votre email</h5>
    <p class="text-muted small mb-0">
        Merci de vous être inscrit ! Avant de commencer, veuillez vérifier votre adresse email
        en cliquant sur le lien que nous venons de vous envoyer.
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success py-2 mb-3">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="alert alert-info py-3 mb-3" role="alert">
    <div class="small">
        <i class="bi bi-envelope me-2"></i>
        Email envoyé à <strong>{{ auth()->user()->email }}</strong>
    </div>
    <div class="text-muted small mt-1">Vérifiez vos spams si vous ne le trouvez pas.</div>
</div>

<form action="{{ route('verification.send') }}" method="POST">
    @csrf
    <button class="btn btn-outline-primary w-100 mb-3">
        <i class="bi bi-arrow-repeat me-2"></i>Renvoyer l'email de vérification
    </button>
</form>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button class="btn btn-light w-100 text-muted small border-0">
        <i class="bi bi-box-arrow-left me-2"></i>Se déconnecter
    </button>
</form>
@endsection
