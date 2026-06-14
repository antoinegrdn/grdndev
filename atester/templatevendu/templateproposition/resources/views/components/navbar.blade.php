<nav class="navbar navbar-main navbar-expand-lg sticky-top">
    <div class="container">

        {{-- Logo ou nom --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            @if(config('site.logo'))
                <img src="{{ asset(config('site.logo')) }}" alt="{{ config('site.name') }}" height="40">
            @else
                {{ config('site.name') }}
            @endif
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-label="Menu">
            <i class="bi bi-list text-white fs-3"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 py-2 py-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}"
                       href="{{ route('services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                       href="{{ route('contact') }}">Contact</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="nav-link btn-nav-cta" href="{{ route('contact') }}">
                        <i class="bi bi-telephone-fill me-1"></i>
                        {{ config('site.phone') }}
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>
