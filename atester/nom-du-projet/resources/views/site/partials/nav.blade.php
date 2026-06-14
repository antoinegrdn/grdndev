<nav class="navbar navbar-expand-lg sticky-top site-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
            @if($site->logo_path)
                <img src="{{ asset('storage/' . $site->logo_path) }}" alt="{{ $site->business_name }}" class="site-logo">
            @endif
            <span>{{ $site->business_name }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#about">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                @if($site->setting?->show_gallery)<li class="nav-item"><a class="nav-link" href="#gallery">Réalisations</a></li>@endif
                @if($site->setting?->show_testimonials)<li class="nav-item"><a class="nav-link" href="#testimonials">Avis</a></li>@endif
                @if($site->setting?->show_faq)<li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>@endif
                <li class="nav-item"><a class="btn btn-primary-custom" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>
