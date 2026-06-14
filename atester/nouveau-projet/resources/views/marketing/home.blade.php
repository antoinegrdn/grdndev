@extends('layouts.marketing')

@section('title', 'MAINTFLOW — Gestion d\'interventions & maintenance')
@section('meta_description', 'Toutes vos interventions organisées automatiquement. Gérez clients, techniciens, plannings et rapports PDF depuis une seule plateforme SaaS.')

@section('content')

{{-- HERO --}}
<section class="mf-hero text-white position-relative">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <span class="badge bg-white text-primary px-3 py-2">✨ Essai gratuit 14 jours</span>
                    <span class="text-white-50 small">Aucune carte requise</span>
                </div>
                <h1 class="display-5 fw-bold mb-4 lh-sm">
                    Toutes vos interventions<br>
                    <span style="color:#a5b4fc;">organisées automatiquement.</span>
                </h1>
                <p class="fs-5 text-white-50 mb-5">
                    MAINTFLOW réunit la gestion de vos clients, techniciens, plannings, photos et rapports PDF dans un seul outil moderne. Conçu pour artisans, piscinistes, sociétés de maintenance et PME techniques.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-semibold text-primary">
                        <i class="bi bi-rocket-takeoff me-2"></i>Commencer gratuitement
                    </a>
                    <a href="{{ route('features') }}" class="btn btn-outline-light btn-lg px-4">
                        Voir les fonctionnalités <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="mt-4 d-flex gap-4 flex-wrap">
                    <div class="d-flex align-items-center gap-2 text-white-50 small">
                        <i class="bi bi-check-circle-fill text-success"></i>Aucune installation
                    </div>
                    <div class="d-flex align-items-center gap-2 text-white-50 small">
                        <i class="bi bi-check-circle-fill text-success"></i>Données sécurisées RGPD
                    </div>
                    <div class="d-flex align-items-center gap-2 text-white-50 small">
                        <i class="bi bi-check-circle-fill text-success"></i>Support en français
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-white rounded-4 shadow-lg overflow-hidden" style="opacity:.95;">
                    <div style="background:#1e1b4b;padding:.75rem 1rem;display:flex;gap:.5rem;align-items:center;">
                        <div style="width:10px;height:10px;background:#ef4444;border-radius:50%;"></div>
                        <div style="width:10px;height:10px;background:#f59e0b;border-radius:50%;"></div>
                        <div style="width:10px;height:10px;background:#10b981;border-radius:50%;"></div>
                        <span style="color:rgba(255,255,255,.5);font-size:.7rem;margin-left:.5rem;">MAINTFLOW — Dashboard</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-2 mb-3">
                            @foreach([['yellow','bi-clock','12','Aujourd\'hui'],['blue','bi-arrow-clockwise','3','En cours'],['red','bi-exclamation','1','En retard'],['green','bi-check-circle','47','Ce mois']] as [$color,$icon,$val,$label])
                            <div class="col-6 col-sm-3">
                                <div class="mf-stat p-2">
                                    <div class="mf-stat-icon {{ $color }}" style="width:32px;height:32px;font-size:.85rem;"><i class="bi {{ $icon }}"></i></div>
                                    <div><div class="mf-stat-value" style="font-size:1.2rem;">{{ $val }}</div><div class="mf-stat-label" style="font-size:.7rem;">{{ $label }}</div></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="mf-card p-3" style="border-radius:8px;">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="fw-semibold">Interventions récentes</small>
                                <small class="text-muted">Voir tout</small>
                            </div>
                            @foreach([['Entretien PAC','Hôtel du Parc','Martin D.','termine','09:00'],['Réparation filtre','Résidence Belle-Vue','Sophie L.','en_cours','11:30'],['Inspection annuelle','SARL Dupont','Martin D.','urgent','14:00']] as [$title,$client,$tech,$status,$time])
                            <div class="d-flex align-items-center gap-2 py-1 border-bottom">
                                <div class="flex-grow-1">
                                    <div style="font-size:.75rem;font-weight:600;">{{ $title }}</div>
                                    <div style="font-size:.65rem;color:#9ca3af;">{{ $client }} · {{ $tech }}</div>
                                </div>
                                <span class="badge-status status-{{ $status }}" style="font-size:.62rem;">{{ ['termine'=>'Terminé','en_cours'=>'En cours','urgent'=>'Urgent'][$status] }}</span>
                                <span style="font-size:.65rem;color:#9ca3af;">{{ $time }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Social proof --}}
<section class="py-4 bg-light border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-center gap-5 align-items-center text-muted small">
            <span><strong class="text-dark fs-4">500+</strong><br>entreprises</span>
            <span><strong class="text-dark fs-4">12k+</strong><br>interventions/mois</span>
            <span><strong class="text-dark fs-4">4.9/5</strong><br>satisfaction</span>
            <span><strong class="text-dark fs-4">99.9%</strong><br>disponibilité</span>
        </div>
    </div>
</section>

{{-- Features Grid --}}
<section class="py-6 py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">Tout ce qu'il vous faut<br>dans un seul outil</h2>
            <p class="text-muted fs-5 mt-2">Conçu pour les professionnels du terrain</p>
        </div>
        <div class="mf-features-grid">
            @foreach([
                ['bi-calendar3','Calendrier interactif','Planning drag & drop, vues jour/semaine/mois, rappels automatiques et filtrage par technicien.'],
                ['bi-people','Gestion clients','Fiche client complète, historique interventions, équipements associés et suivi contrats.'],
                ['bi-images','Photos avant/après','Upload multiple, galerie organisée, caméra mobile et photos horodatées.'],
                ['bi-pen','Signature numérique','Signature tactile du client directement depuis l\'application, intégrée au rapport PDF.'],
                ['bi-file-earmark-pdf','Rapports PDF auto','Rapports A4 professionnels générés en 1 clic avec photos, signature et détails d\'intervention.'],
                ['bi-cpu','Gestion équipements','Suivi des équipements clients : N° série, garantie, historique maintenance et alertes.'],
                ['bi-bell','Rappels intelligents','Rappels automatiques pour les maintenances, renouvellements de contrats et interventions.'],
                ['bi-people-fill','Multi-techniciens','Assignez, suivez et gérez votre équipe. Chaque technicien voit uniquement ses interventions.'],
                ['bi-shield-check','Sécurisé RGPD','Données hébergées en France, chiffrement SSL, sauvegardes quotidiennes.'],
            ] as [$icon, $title, $desc])
            <div class="mf-feature-card">
                <div class="mf-stat-icon purple mb-3" style="width:48px;height:48px;font-size:1.2rem;border-radius:10px;">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <h5 class="fw-bold mb-2">{{ $title }}</h5>
                <p class="text-muted small mb-0">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Who is it for --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Pour quel secteur êtes-vous ?</h2>
        </div>
        <div class="row g-3">
            @foreach([
                ['bi-water','Piscinistes','Suivi filtres, pompes, analyses eau et interventions saisonnières.'],
                ['bi-wind','Climatisation / CVC','Entretiens, PAC, VMC, fiches techniques et rapports conformité.'],
                ['bi-lightning','Électriciens','Visites périodiques, vérifications conformité et rapports d\'intervention.'],
                ['bi-droplet','Plombiers','Dépannages, entretiens chaudières et suivi équipements.'],
                ['bi-stars','Nettoyage','Planning techniciens, comptes rendus et photos avant/après.'],
                ['bi-building','Syndics','Suivi interventions copropriétés, prestataires et historique.'],
            ] as [$icon, $title, $desc])
            <div class="col-6 col-lg-2">
                <div class="text-center p-3">
                    <div class="mf-stat-icon purple mx-auto mb-2" style="width:50px;height:50px;font-size:1.2rem;border-radius:12px;">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <div class="fw-semibold small">{{ $title }}</div>
                    <div class="x-small text-muted mt-1">{{ $desc }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Ce que disent nos clients</h2>
        <div class="row g-3">
            @foreach([
                ['Thomas R.','Pisciniste, Lyon','★★★★★','MAINTFLOW a transformé ma gestion quotidienne. Je génère mes rapports PDF en 2 minutes au lieu de 30. Mes clients adorent !'],
                ['Marie L.','Responsable maintenance, Paris','★★★★★','Enfin un outil adapté aux PME techniques. Le calendrier drag & drop et la signature numérique sont parfaits pour notre équipe de 5 techniciens.'],
                ['Karim B.','Électricien, Marseille','★★★★☆','Simple, efficace, moderne. Je gère tout depuis mon téléphone sur les chantiers. Le support répond en moins de 2h.'],
            ] as [$name, $role, $stars, $text])
            <div class="col-md-4">
                <div class="mf-testimonial h-100">
                    <div class="text-warning mb-3">{{ $stars }}</div>
                    <p class="text-muted mb-4 fst-italic">"{{ $text }}"</p>
                    <div class="fw-semibold">{{ $name }}</div>
                    <div class="small text-muted">{{ $role }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Pricing preview --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Tarifs simples et transparents</h2>
            <p class="text-muted">Commencez gratuitement, passez à un plan payant quand vous êtes prêt.</p>
        </div>
        <div class="row g-3 justify-content-center">
            @foreach($plans as $key => $plan)
            <div class="col-md-4" style="max-width:340px;">
                <div class="mf-pricing-card {{ $key === 'pro' ? 'featured' : '' }} h-100">
                    @if($key === 'pro')
                        <div class="badge bg-primary mb-3">Recommandé</div>
                    @endif
                    <h4 class="fw-bold mb-1">{{ $plan['name'] }}</h4>
                    <div class="display-6 fw-bold mb-1">{{ $plan['price_monthly'] }}€<span class="fs-5 fw-normal text-muted">/mois</span></div>
                    <div class="text-muted small mb-4">{{ $plan['price_yearly'] }}€/an (2 mois offerts)</div>
                    <ul class="list-unstyled small mb-4">
                        <li class="mb-2"><i class="bi bi-check-lg text-success me-2"></i>{{ $plan['features']['clients'] === -1 ? 'Clients illimités' : 'Jusqu\'à '.$plan['features']['clients'].' clients' }}</li>
                        <li class="mb-2"><i class="bi bi-check-lg text-success me-2"></i>{{ $plan['features']['technicians'] === -1 ? 'Techniciens illimités' : $plan['features']['technicians'].' technicien(s)' }}</li>
                        <li class="mb-2"><i class="bi bi-check-lg text-success me-2"></i>{{ $plan['features']['storage_gb'] }} Go de stockage</li>
                        <li class="mb-2"><i class="bi bi-check-lg text-success me-2"></i>Rapports PDF illimités</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn {{ $key === 'pro' ? 'btn-primary' : 'btn-outline-primary' }} w-100 fw-semibold">
                        Commencer gratuitement
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA Final --}}
<section class="mf-hero py-5 text-center">
    <div class="container position-relative" style="z-index:1;">
        <h2 class="display-5 fw-bold text-white mb-3">Prêt à simplifier votre gestion ?</h2>
        <p class="text-white-50 fs-5 mb-5">Rejoignez 500+ professionnels qui gèrent leurs interventions avec MAINTFLOW.</p>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 fw-semibold text-primary">
            <i class="bi bi-rocket-takeoff me-2"></i>Démarrer l'essai gratuit — 14 jours
        </a>
    </div>
</section>

@endsection
