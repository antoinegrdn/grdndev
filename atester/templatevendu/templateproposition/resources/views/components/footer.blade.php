<footer class="footer-main">
    <div class="container">
        <div class="row g-4">

            {{-- Colonne 1 : À propos --}}
            <div class="col-lg-4">
                <h5>{{ config('site.name') }}</h5>
                <p>{{ config('site.description') }}</p>
                <p class="mb-1">
                    <i class="bi bi-geo-alt-fill me-2" style="color: var(--color-primary)"></i>
                    {{ config('site.address') }}
                </p>
                <p class="mb-0">
                    <i class="bi bi-clock-fill me-2" style="color: var(--color-primary)"></i>
                    {{ config('site.hours') }}
                </p>
            </div>

            {{-- Colonne 2 : Navigation --}}
            <div class="col-sm-6 col-lg-2 offset-lg-1">
                <h5>Navigation</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="mb-2"><a href="{{ route('services') }}">Services</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            {{-- Colonne 3 : Contact --}}
            <div class="col-sm-6 col-lg-3">
                <h5>Contact</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="tel:{{ preg_replace('/\s/', '', config('site.phone')) }}">
                            <i class="bi bi-telephone-fill me-2"></i>{{ config('site.phone') }}
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="mailto:{{ config('site.email') }}">
                            <i class="bi bi-envelope-fill me-2"></i>{{ config('site.email') }}
                        </a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-pin-map-fill me-2"></i>{{ config('site.zone') }}
                    </li>
                </ul>
            </div>

            {{-- Colonne 4 : Réseaux sociaux --}}
            <div class="col-lg-2">
                <h5>Suivez-nous</h5>
                <div class="d-flex gap-2 flex-wrap">
                    @if(config('site.socials.facebook'))
                        <a href="{{ config('site.socials.facebook') }}" target="_blank" rel="noopener"
                           class="social-link" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                    @if(config('site.socials.instagram'))
                        <a href="{{ config('site.socials.instagram') }}" target="_blank" rel="noopener"
                           class="social-link" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if(config('site.socials.linkedin'))
                        <a href="{{ config('site.socials.linkedin') }}" target="_blank" rel="noopener"
                           class="social-link" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    @endif
                    @if(config('site.socials.twitter'))
                        <a href="{{ config('site.socials.twitter') }}" target="_blank" rel="noopener"
                           class="social-link" aria-label="Twitter / X">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                    @endif
                </div>
            </div>

        </div>{{-- /row --}}

        <div class="footer-bottom">
            <p class="mb-0">
                &copy; {{ date('Y') }} {{ config('site.name') }} · Tous droits réservés
                <span class="mx-2">·</span>
                <a href="{{ route('contact') }}">Mentions légales</a>
            </p>
        </div>

    </div>
</footer>
