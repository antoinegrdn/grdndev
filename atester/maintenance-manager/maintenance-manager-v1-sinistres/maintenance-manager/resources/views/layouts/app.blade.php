<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Maintenance Manager') }}</title>
  @vite(['resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ url('/') }}">Maintenance Manager</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div id="nav" class="collapse navbar-collapse">
      @auth
        @php
          $user = auth()->user();
          $isAdmin = ($user->role ?? null) === 'admin';
        @endphp

        <ul class="navbar-nav me-auto">

          <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('incidents.index') }}">Sinistres</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('meters.index') }}">Relevés</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('warehouses.index') }}">Stocks</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('companies.index') }}">Entreprises</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('appointments.index') }}">Calendrier</a></li>

          {{-- Gestion utilisateurs : admin uniquement --}}
          @if($isAdmin)
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Admin</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('locations.index') }}">Maisons</a></li>
                <li><a class="dropdown-item" href="{{ route('items.index') }}">Articles</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Utilisateurs</a></li>
                <li><a class="dropdown-item" href="{{ route('invitations.create') }}">Inviter un collègue</a></li>
              </ul>
            </li>
          @endif

        </ul>
      @else
        <span class="navbar-text text-white-50">Veuillez vous connecter</span>
      @endauth

      <div class="d-flex align-items-center gap-2 text-white-50">
        @auth
          <span class="small">
            {{ $user->name }} ({{ $user->role }})
          </span>

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm">Déconnexion</button>
          </form>
        @else
          <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Connexion</a>

          @if (Route::has('register'))
            <a class="btn btn-outline-success btn-sm" href="{{ route('register') }}">Créer un compte</a>
          @endif
        @endauth
      </div>
    </div>
  </div>
</nav>

<main class="container py-4">
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <div class="fw-semibold mb-2">Erreurs :</div>
      <ul class="mb-0">
        @foreach($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @yield('content')
</main>

</body>
</html>
