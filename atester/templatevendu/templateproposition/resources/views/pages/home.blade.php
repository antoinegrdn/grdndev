@extends('layouts.app')

@section('content')

{{-- ========================================================
     HERO
     ======================================================== --}}
<section class="hero-section">

    @if(config('site.hero.image'))
        <img class="hero-img" src="{{ asset(config('site.hero.image')) }}" alt="Hero">
    @endif

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center hero-content">
                <span class="hero-badge">
                    <i class="bi bi-shield-check me-1"></i>
                    Électricien certifié RGE · {{ config('site.zone') }}
                </span>
                <h1 class="hero-title">{{ config('site.hero.title') }}</h1>
                <p class="hero-subtitle">{{ config('site.hero.subtitle') }}</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-pencil-fill me-2"></i>{{ config('site.hero.cta_text') }}
                    </a>
                    <a href="tel:{{ preg_replace('/\s/', '', config('site.phone')) }}"
                       class="btn btn-outline-primary btn-lg" style="border-color:#fff;color:#fff;">
                        <i class="bi bi-telephone-fill me-2"></i>{{ config('site.phone') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

</section>

{{-- ========================================================
     STATS
     ======================================================== --}}
<section class="stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            @foreach(config('site.stats') as $stat)
            <div class="col-6 col-md-3">
                <div class="stat-value">{{ $stat['value'] }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================================================
     SERVICES (aperçu 3 premiers)
     ======================================================== --}}
<section class="py-6 bg-light-custom" style="padding: 5rem 0;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Nos services</h2>
            <div class="title-underline mx-auto"></div>
            <p class="section-subtitle mt-3">Un savoir-faire reconnu pour tous vos travaux électriques</p>
        </div>

        <div class="row g-4">
            @foreach(array_slice(config('site.services'), 0, 3) as $service)
            <div class="col-md-4">
                <div class="card service-card h-100">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon mb-3">
                            <i class="bi {{ $service['icon'] }}"></i>
                        </div>
                        <h5 class="card-title">{{ $service['title'] }}</h5>
                        <p class="card-text text-muted">{{ $service['description'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('services') }}" class="btn btn-outline-primary btn-lg">
                Voir tous nos services <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>

    </div>
</section>

{{-- ========================================================
     CTA INTERMÉDIAIRE
     ======================================================== --}}
<section class="cta-section">
    <div class="container text-center">
        <h2>Besoin d'un électricien rapidement ?</h2>
        <p class="lead opacity-75 mt-2 mb-4">
            Devis gratuit sous 24h · Déplacement offert · Certifié RGE · Aucun engagement
        </p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-pencil-fill me-2"></i>Demander un devis
            </a>
            <a href="tel:{{ preg_replace('/\s/', '', config('site.phone')) }}"
               class="btn btn-accent btn-lg">
                <i class="bi bi-telephone-fill me-2"></i>Appeler maintenant
            </a>
        </div>
    </div>
</section>

{{-- ========================================================
     TÉMOIGNAGES
     ======================================================== --}}
<section style="padding: 5rem 0;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Ils nous font confiance</h2>
            <div class="title-underline mx-auto"></div>
        </div>

        <div class="row g-4">
            @foreach(config('site.testimonials') as $t)
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="stars mb-2">
                        @for($i = 0; $i < $t['rating']; $i++)
                            <i class="bi bi-star-fill"></i>
                        @endfor
                    </div>
                    <p class="testimonial-text mb-3">"{{ $t['text'] }}"</p>
                    <p class="testimonial-author mb-0">{{ $t['name'] }}</p>
                    <small class="text-muted">{{ $t['city'] }}</small>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ========================================================
     ZONE D'INTERVENTION
     ======================================================== --}}
<section class="bg-light-custom" style="padding: 4rem 0;">
    <div class="container text-center">
        <h2 class="section-title">Zone d'intervention</h2>
        <div class="title-underline mx-auto mb-4"></div>
        <p class="lead text-muted">
            <i class="bi bi-geo-alt-fill me-2" style="color: var(--color-primary)"></i>
            Nous intervenons sur <strong>{{ config('site.zone') }}</strong>
        </p>
        <p class="text-muted">{{ config('site.hours') }}</p>
    </div>
</section>

@endsection
