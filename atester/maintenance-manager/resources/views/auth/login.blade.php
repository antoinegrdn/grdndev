@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4">
      <h1 class="h4 mb-3">Connexion</h1>

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-3">
          <label class="form-label">Mot de passe</label>
          <input type="password" class="form-control" name="password" required>
        </div>

        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label" for="remember">Se souvenir de moi</label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
          <a class="text-decoration-none" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
          <button class="btn btn-primary">Se connecter</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
