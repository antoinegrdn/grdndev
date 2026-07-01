@extends('layouts.guest')
@section('title', 'Créer un foyer')

@section('content')
<h5 class="fw-bold mb-1">Bienvenue !</h5>
<p class="text-muted small mb-4">Créez votre foyer ou rejoignez-en un avec un code d'invitation.</p>

@if($errors->any())
    <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
@endif

<form action="{{ route('household.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold">Nom du foyer</label>
        <input type="text" name="name" class="form-control" placeholder="Ex: Famille Martin" value="{{ old('name') }}" required autofocus>
    </div>
    <button class="btn btn-primary w-100 fw-semibold">Créer mon foyer</button>
</form>

<div class="text-center my-3 text-muted small">— ou —</div>

<a href="{{ route('household.join') }}" class="btn btn-outline-secondary w-100">
    <i class="bi bi-people me-2"></i>Rejoindre avec un code
</a>
@endsection
