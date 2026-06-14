<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('public.home') }}">
      {{ $tenant->name }}
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublic">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div id="navPublic" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}" href="{{ route('public.home') }}">Accueil</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.services') ? 'active' : '' }}" href="{{ route('public.services') }}">Services</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.projects') ? 'active' : '' }}" href="{{ route('public.projects') }}">Réalisations</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}" href="{{ route('public.about') }}">À propos</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}" href="{{ route('public.contact') }}">Contact</a></li>
      </ul>

      <div class="d-flex ms-lg-3 gap-2">
        <a class="btn btn-brand text-white" href="{{ route('public.contact') }}">Devis gratuit</a>
      </div>
    </div>
  </div>
</nav>
