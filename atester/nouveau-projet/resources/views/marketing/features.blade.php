@extends('layouts.marketing')
@section('title', 'Fonctionnalités MAINTFLOW')
@section('meta_description', 'Découvrez toutes les fonctionnalités MAINTFLOW : calendrier, interventions, photos, signature client, rapports PDF, équipements et plus.')

@section('content')
<section class="py-5 text-center" style="background:linear-gradient(135deg,#1e1b4b,#4f46e5);">
    <div class="container py-3">
        <h1 class="display-5 fw-bold text-white mb-3">Toutes les fonctionnalités</h1>
        <p class="text-white-50 fs-5">Un outil complet pensé pour les professionnels du terrain.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @foreach([
            ['bi-wrench-adjustable','Gestion des interventions','Module central de MAINTFLOW. Créez, assignez et suivez chaque intervention avec statut, priorité, historique photos et compte rendu. Générez le rapport PDF en 1 clic.',['Statuts en temps réel','Priorités (basse à critique)','Compte rendu technicien','Matériel utilisé','Signature numérique','Génération rapport PDF'],'text-primary'],
            ['bi-calendar3','Calendrier interactif','Vue mensuelle, hebdomadaire et journalière style Google Calendar. Glissez-déposez les interventions pour les reprogrammer. Filtrez par technicien.',['Vue mois / semaine / jour','Drag & drop','Filtrage par technicien','Codes couleur par statut','Rappels intégrés','Synchronisation temps réel'],'text-success'],
            ['bi-people','Gestion clients','Fiches clients complètes avec historique d\'interventions, équipements associés, contrats actifs et notes internes.',['Fiche complète','Historique interventions','Équipements associés','Contrats liés','Notes internes','Recherche AJAX instantanée'],'text-warning'],
            ['bi-images','Photos & galerie','Upload multiple depuis l\'application ou directement depuis la caméra mobile. Photos organisées en avant/après avec légendes.',['Upload multiple','Caméra mobile directe','Photos avant/après','Compression automatique','Galerie organisée','Intégration rapport PDF'],'text-danger'],
        ] as $i => [$icon, $title, $desc, $feats, $color])
        <div class="row g-5 align-items-center py-5 {{ $i % 2 === 0 ? '' : 'flex-row-reverse' }} {{ $i > 0 ? 'border-top' : '' }}">
            <div class="col-lg-6">
                <div class="mf-stat-icon {{ ['purple','green','orange','red'][$i] ?? 'purple' }} mb-4" style="width:56px;height:56px;font-size:1.5rem;border-radius:14px;">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <h2 class="fw-bold mb-3">{{ $title }}</h2>
                <p class="text-muted fs-5 mb-4">{{ $desc }}</p>
                <div class="row g-2">
                    @foreach($feats as $f)
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2 small">
                                <i class="bi bi-check-circle-fill {{ $color }}"></i>
                                {{ $f }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-light rounded-4 p-4" style="min-height:250px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi {{ $icon }} text-muted" style="font-size:5rem;opacity:.2;"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Prêt à essayer MAINTFLOW ?</h2>
        <p class="text-white-50 mb-4">14 jours gratuits, aucune carte bancaire requise.</p>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 fw-semibold text-primary">Commencer maintenant</a>
    </div>
</section>
@endsection
