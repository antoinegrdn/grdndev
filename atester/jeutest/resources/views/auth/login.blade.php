@extends('layout')

@section('title', 'Connexion - Terres Lentes')

@section('body')
<main class="auth-shell">
    <form method="post" action="{{ route('login') }}" class="auth-panel">
        @csrf
        <h1>Terres Lentes</h1>
        <label class="form-label">Email</label>
        <input class="form-control" name="email" type="email" value="{{ old('email') }}" required autofocus>
        <label class="form-label mt-3">Mot de passe</label>
        <input class="form-control" name="password" type="password" required>
        @error('email')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        <button class="btn btn-warning w-100 mt-4">Entrer</button>
        <a class="btn btn-link w-100 mt-2" href="{{ route('register') }}">Creer un compte</a>
    </form>
</main>
@endsection
