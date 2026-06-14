@extends('layouts.app')

@section('content')

{{-- ── Page Hero ── --}}
<section class="page-hero">
    <div class="container">
        <h1>Contactez-nous</h1>
        <p class="lead opacity-75 mt-2">
            Un devis gratuit, une question ? Répondons-y ensemble.
        </p>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb justify-content-center" style="background:transparent;">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="text-white opacity-75">Accueil</a>
                </li>
                <li class="breadcrumb-item active text-white">Contact</li>
            </ol>
        </nav>
    </div>
</section>

{{-- ── Contenu ── --}}
<section style="padding: 5rem 0;">
    <div class="container">
        <div class="row g-5 align-items-start">

            {{-- ── Informations de contact ── --}}
            <div class="col-lg-4">
                <h2 class="section-title">Parlons-nous</h2>
                <div class="title-underline mb-4"></div>

                <div class="contact-info-item">
                    <div class="icon-box"><i class="bi bi-telephone-fill"></i></div>
                    <div>
                        <strong>Téléphone</strong><br>
                        <a href="tel:{{ preg_replace('/\s/', '', config('site.phone')) }}"
                           class="text-decoration-none text-muted">
                            {{ config('site.phone') }}
                        </a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="icon-box"><i class="bi bi-envelope-fill"></i></div>
                    <div>
                        <strong>Email</strong><br>
                        <a href="mailto:{{ config('site.email') }}"
                           class="text-decoration-none text-muted">
                            {{ config('site.email') }}
                        </a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <strong>Adresse</strong><br>
                        <span class="text-muted">{{ config('site.address') }}</span>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="icon-box"><i class="bi bi-clock-fill"></i></div>
                    <div>
                        <strong>Horaires</strong><br>
                        <span class="text-muted">{{ config('site.hours') }}</span>
                    </div>
                </div>

                {{-- Réseaux sociaux --}}
                <div class="d-flex gap-2 mt-3">
                    @if(config('site.socials.facebook'))
                        <a href="{{ config('site.socials.facebook') }}" target="_blank" class="social-link">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                    @if(config('site.socials.instagram'))
                        <a href="{{ config('site.socials.instagram') }}" target="_blank" class="social-link">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                </div>
            </div>

            {{-- ── Formulaire ── --}}
            <div class="col-lg-8">
                <div class="contact-card">

                    <h3 class="fw-bold mb-1" style="color: var(--color-secondary)">
                        Demande de devis gratuit
                    </h3>
                    <p class="text-muted mb-4">Réponse sous 24h · Aucun engagement</p>

                    {{-- Message de succès --}}
                    @if(session('success'))
                        <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    {{-- Erreurs globales --}}
                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" novalidate>
                        @csrf

                        <div class="row g-3">

                            <div class="col-sm-6">
                                <label for="name" class="form-label fw-semibold">
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name"
                                       value="{{ old('name') }}"
                                       placeholder="Jean Dupont" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="email" class="form-label fw-semibold">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email"
                                       value="{{ old('email') }}"
                                       placeholder="jean@exemple.fr" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="phone" class="form-label fw-semibold">Téléphone</label>
                                <input type="tel"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       id="phone" name="phone"
                                       value="{{ old('phone') }}"
                                       placeholder="06 12 34 56 78">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="subject" class="form-label fw-semibold">Sujet</label>
                                <select class="form-select @error('subject') is-invalid @enderror"
                                        id="subject" name="subject">
                                    <option value="">Choisir...</option>
                                    @foreach(config('site.services') as $s)
                                        <option value="{{ $s['title'] }}"
                                                {{ old('subject') === $s['title'] ? 'selected' : '' }}>
                                            {{ $s['title'] }}
                                        </option>
                                    @endforeach
                                    <option value="Autre" {{ old('subject') === 'Autre' ? 'selected' : '' }}>
                                        Autre
                                    </option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label fw-semibold">
                                    Message <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('message') is-invalid @enderror"
                                          id="message" name="message"
                                          rows="5"
                                          placeholder="Décrivez votre projet, vos besoins..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-send-fill me-2"></i>Envoyer ma demande
                                </button>
                            </div>

                            <div class="col-12">
                                <p class="text-muted small text-center mb-0">
                                    <i class="bi bi-lock-fill me-1"></i>
                                    Vos données sont confidentielles et ne seront jamais partagées.
                                </p>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
