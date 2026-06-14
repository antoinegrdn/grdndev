<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MAINTFLOW') — Gestion d'interventions & maintenance</title>
    <meta name="description" content="@yield('meta_description', 'MAINTFLOW — Logiciel SaaS de gestion d\'interventions, maintenance et conformité pour artisans, techniciens et PME techniques.')">
    <meta property="og:title" content="@yield('title', 'MAINTFLOW')">
    <meta property="og:description" content="@yield('meta_description', 'Gérez vos interventions, clients et techniciens depuis une seule plateforme.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css'])
</head>
<body style="background:#fff;">
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top" style="z-index:1000;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                <div class="mf-logo-icon"><i class="bi bi-tools"></i></div>
                <span class="fw-bold fs-5">MAINTFLOW</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto ms-4 gap-1">
                    <li class="nav-item"><a class="nav-link fw-medium {{ request()->routeIs('features') ? 'text-primary' : '' }}" href="{{ route('features') }}">Fonctionnalités</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium {{ request()->routeIs('pricing') ? 'text-primary' : '' }}" href="{{ route('pricing') }}">Tarifs</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium {{ request()->routeIs('contact') ? 'text-primary' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <div class="d-flex gap-2 align-items-center">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Mon espace <i class="bi bi-arrow-right ms-1"></i></a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Connexion</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Essai gratuit</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    {{-- Footer --}}
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="mf-logo-icon"><i class="bi bi-tools"></i></div>
                        <span class="fw-bold fs-5">MAINTFLOW</span>
                    </div>
                    <p class="text-white-50 small">Logiciel SaaS de gestion d'interventions pour artisans, techniciens et sociétés de maintenance.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-3">Produit</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('features') }}" class="text-white-50 text-decoration-none">Fonctionnalités</a></li>
                        <li class="mb-2"><a href="{{ route('pricing') }}" class="text-white-50 text-decoration-none">Tarifs</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}" class="text-white-50 text-decoration-none">Essai gratuit</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-3">Support</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Contact</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Documentation</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-3">Légal</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">CGU</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Confidentialité</a></li>
                        <li class="mb-2"><a href="{{ route('sitemap') }}" class="text-white-50 text-decoration-none">Sitemap</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary mt-4">
            <div class="d-flex justify-content-between align-items-center small text-white-50">
                <span>© {{ date('Y') }} MAINTFLOW. Tous droits réservés.</span>
                <span>Fait en 🇫🇷 avec ❤️</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/app.js'])
</body>
</html>
