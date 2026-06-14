@extends('layout')

@section('title', 'Inscription - Terres Lentes')

@section('body')
<main class="auth-shell">
    <form method="post" action="{{ route('register') }}" class="auth-panel">
        @csrf
        <h1>Nouveau personnage</h1>
        <label class="form-label">Nom</label>
        <input class="form-control" name="name" value="{{ old('name') }}" required autofocus maxlength="40">
        <label class="form-label mt-3">Email</label>
        <input class="form-control" name="email" type="email" value="{{ old('email') }}" required>
        <label class="form-label mt-3">Mot de passe</label>
        <input class="form-control" name="password" type="password" required minlength="8">
        <label class="form-label mt-3">Confirmation</label>
        <input class="form-control" name="password_confirmation" type="password" required minlength="8">
        @if ($errors->any())<div class="text-danger small mt-2">{{ $errors->first() }}</div>@endif
        <button class="btn btn-warning w-100 mt-4">Commencer</button>
        <a class="btn btn-link w-100 mt-2" href="{{ route('login') }}">Deja inscrit</a>
    </form>
</main>
@endsection
