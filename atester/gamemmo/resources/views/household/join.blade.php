@extends('layouts.guest')
@section('title', 'Rejoindre un foyer')

@section('content')
<h5 class="fw-bold mb-4">Rejoindre un foyer</h5>

@if($errors->any())
    <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
@endif

<form action="{{ route('household.join.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold">Code d'invitation</label>
        <input type="text" name="invite_code" class="form-control text-uppercase" placeholder="Ex: AB12CD34" value="{{ old('invite_code') }}" required autofocus style="letter-spacing:2px;font-size:1.1rem">
    </div>
    <button class="btn btn-primary w-100 fw-semibold">Rejoindre</button>
</form>
<hr class="my-3">
<a href="{{ route('household.create') }}" class="btn btn-outline-secondary w-100">
    <i class="bi bi-plus-circle me-2"></i>Créer un nouveau foyer
</a>
@endsection
