@extends('layouts.marketing')
@section('title', 'Tarifs MAINTFLOW')
@section('meta_description', 'Tarifs MAINTFLOW — Plans Solo, Pro et Team. Essai gratuit 14 jours. Aucune carte bancaire requise.')

@section('content')
<section class="py-5 text-center" style="background:linear-gradient(135deg,#1e1b4b,#4f46e5);padding-bottom:6rem!important;">
    <div class="container">
        <h1 class="display-5 fw-bold text-white mb-3">Des tarifs clairs pour chaque équipe</h1>
        <p class="text-white-50 fs-5">Commencez par l'essai gratuit 14 jours, sans carte bancaire.</p>
    </div>
</section>

<section class="py-5" style="margin-top:-3rem;">
    <div class="container">
        <div class="row g-4 justify-content-center">
            @foreach($plans as $key => $plan)
            <div class="col-md-4">
                <div class="mf-pricing-card {{ $key === 'pro' ? 'featured' : '' }} h-100 d-flex flex-column">
                    @if($key === 'pro')
                        <div class="badge bg-primary mb-3 w-fit">⭐ Recommandé</div>
                    @endif
                    <div class="flex-grow-1">
                        <h3 class="fw-bold">{{ $plan['name'] }}</h3>
                        <div class="display-5 fw-bold my-3">{{ $plan['price_monthly'] }}<span class="fs-4 fw-normal text-muted">€/mois</span></div>
                        <div class="text-muted small mb-4">ou {{ $plan['price_yearly'] }}€/an (économisez {{ $plan['price_monthly'] * 12 - $plan['price_yearly'] }}€)</div>
                        <hr>
                        <ul class="list-unstyled mt-3">
                            <li class="py-2 d-flex gap-2"><i class="bi bi-check-circle-fill text-success"></i>{{ $plan['features']['clients'] === -1 ? 'Clients illimités' : 'Jusqu\'à '.$plan['features']['clients'].' clients' }}</li>
                            <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>{{ $plan['features']['interventions'] === -1 ? 'Interventions illimitées' : 'Jusqu\'à '.$plan['features']['interventions'].' interventions/an' }}</li>
                            <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>{{ $plan['features']['technicians'] === -1 ? 'Techniciens illimités' : $plan['features']['technicians'].' technicien(s)' }}</li>
                            <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>{{ $plan['features']['storage_gb'] }} Go de stockage photos</li>
                            <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>Rapports PDF professionnels</li>
                            <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>Signature numérique client</li>
                            <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>Calendrier interactif</li>
                            @if($key !== 'solo')
                                <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>Gestion multi-techniciens</li>
                            @endif
                            @if($key === 'team')
                                <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>API access</li>
                                <li class="py-2 d-flex gap-2 border-top"><i class="bi bi-check-circle-fill text-success"></i>Support prioritaire</li>
                            @endif
                        </ul>
                    </div>
                    <a href="{{ route('register') }}" class="btn {{ $key === 'pro' ? 'btn-primary' : 'btn-outline-primary' }} w-100 fw-semibold mt-3 py-2">
                        Démarrer l'essai gratuit
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5 text-muted small">
            <p>Tous les plans incluent 14 jours d'essai gratuit. Aucune carte bancaire requise pour démarrer.</p>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="py-5 bg-light">
    <div class="container" style="max-width:700px;">
        <h2 class="fw-bold text-center mb-5">Questions fréquentes</h2>
        <div class="accordion" id="faqAccordion">
            @foreach([
                ['Puis-je changer de plan à tout moment ?','Oui, vous pouvez upgrader ou downgrader votre plan à tout moment. La différence est calculée au prorata.'],
                ['Mes données sont-elles sécurisées ?','Oui, toutes les données sont chiffrées SSL, hébergées en France et sauvegardées quotidiennement.'],
                ['Y a-t-il un engagement minimum ?','Non, aucun engagement. Vous pouvez annuler à tout moment sans pénalité.'],
                ['L\'essai gratuit est-il vraiment gratuit ?','Oui, 14 jours complets avec toutes les fonctionnalités du plan Pro. Aucune carte requise.'],
                ['Proposez-vous une formation ?','Oui, nous proposons une onboarding personnalisé et une documentation complète en français.'],
            ] as $i => [$q, $a])
            <div class="accordion-item border-0 mb-2">
                <h2 class="accordion-header">
                    <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }} rounded-3 fw-semibold bg-white shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">
                        {{ $q }}
                    </button>
                </h2>
                <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}">
                    <div class="accordion-body text-muted">{{ $a }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
