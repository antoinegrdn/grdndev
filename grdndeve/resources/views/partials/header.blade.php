    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MK2HWNJF"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<nav class="navbar nav-header navbar-expand-lg navbar-light fixed-top shadow-on-scroll">
  <div class="container">
    <a class="navbar-brand nav-grn fw-bold text-primary{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">GRDN DEV</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
  aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
  <span class="navbar-toggler-icon"></span>
</button>

    <div class="collapse navbar-collapse header-a" id="navbarNav">
      <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('projet') ? 'active' : '' }}" href="{{ url('/projet') }}">Projet</a></li>  
                <li class="nav-item"><a class="nav-link {{ request()->is('tarifs') ? 'active' : '' }}" href="{{ url('/tarifs') }}">Tarifs</a></li>  
                <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">À propos</a></li>
              
            </ul>
        </div>
    </div>
</nav>
