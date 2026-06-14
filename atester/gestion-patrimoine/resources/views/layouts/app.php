<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LocaZen') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">LocaZen</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('properties.index') }}">Biens</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tenants.index') }}">Locataires</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('leases.index') }}">Baux</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('rent-dues.index') }}">Échéances</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('payments.index') }}">Encaissements</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('expenses.index') }}">Charges</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('documents.index') }}">Documents</a></li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm">Déconnexion</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @if(session('ok'))
            <div class="alert alert-success">{{ session('ok') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>