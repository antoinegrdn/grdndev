@extends('layouts.app')

@section('content')

{{-- ── Page Hero ── --}}
<section class="page-hero">
    <div class="container">
        <h1>Nos Prestations Électriques</h1>
        <p class="lead opacity-75 mt-2">
            Installation, mise aux normes, domotique et dépannage — réalisés par un électricien certifié RGE.
        </p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center" style="background:transparent;">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="text-white opacity-75">Accueil</a>
                </li>
                <li class="breadcrumb-item active text-white">Services</li>
            </ol>
        </nav>
    </div>
</section>

{{-- ── Liste complète des services ── --}}
<section style="padding: 5rem 0;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Ce que nous faisons</h2>
            <div class="title-underline mx-auto"></div>
            <p class="section-subtitle mt-3">
                Des prestations électriques de qualité pour les particuliers et les professionnels.
            </p>
        </div>

        @foreach(config('site.services') as $index => $service)
        <div class="row align-items-center g-5 mb-6 {{ $index % 2 !== 0 ? 'flex-lg-row-reverse' : '' }}"
             style="margin-bottom: 4rem;">

            {{-- Image --}}
            <div class="col-lg-5">
                <div class="rounded-xl overflow-hidden shadow"
                     style="height: 280px; background: linear-gradient(135deg, var(--color-secondary), #1a252f);">
                    @if(!empty($service['image']))
                        <img src="{{ asset($service['image']) }}"
                             alt="{{ $service['title'] }}"
                             class="w-100 h-100"
                             style="object-fit: cover; opacity: .85;">
                    @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                            <i class="bi {{ $service['icon'] }}" style="font-size: 5rem; color: var(--color-primary); opacity:.7;"></i>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Texte --}}
            <div class="col-lg-7">
                <div class="service-icon mb-3">
                    <i class="bi {{ $service['icon'] }}"></i>
                </div>
                <h3 class="fw-800" style="font-weight:800; color: var(--color-secondary);">
                    {{ $service['title'] }}
                </h3>
                <p class="lead text-muted mt-2">{{ $service['description'] }}</p>
                <ul class="list-unstyled mt-3">
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill me-2" style="color: var(--color-accent)"></i>
                        Devis gratuit et sans engagement
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill me-2" style="color: var(--color-accent)"></i>
                        Intervention rapide — urgences sous 1h
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill me-2" style="color: var(--color-accent)"></i>
                        Électricien certifié RGE Qualifelec
                    </li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-2">
                    Demander un devis <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
        @endforeach

    </div>
</section>

{{-- ── CTA ── --}}
<section class="cta-section">
    <div class="container text-center">
        <h2>Votre besoin électrique ne figure pas dans la liste ?</h2>
        <p class="lead opacity-75 mt-2 mb-4">
            Contactez-nous, nous étudions toutes les demandes — particuliers et professionnels.
        </p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-chat-fill me-2"></i>Nous contacter
        </a>
    </div>
</section>

@endsection
