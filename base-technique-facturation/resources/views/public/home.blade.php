@extends('layouts.public')
@section('title', $tenant->name.' - Accueil')

@section('content')
<section class="bg-soft">
  <div class="container py-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <div class="p-4 rounded-4 hero">
          <h1 class="display-6 fw-bold mb-2">
            {{ $tenant->hero_title ?? 'Artisan de confiance, interventions rapides et travail soigné.' }}
          </h1>
          <p class="lead text-muted mb-3">
            {{ $tenant->hero_subtitle ?? 'Devis clair, délais respectés, accompagnement du début à la fin.' }}
          </p>
          <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-brand text-white" href="{{ route('public.contact') }}">Demander un devis</a>
            <a class="btn btn-outline-secondary" href="{{ route('public.services') }}">Voir les services</a>
          </div>
          @if($tenant->phone)
            <div class="mt-3 small text-muted">Contact : <span class="fw-semibold">{{ $tenant->phone }}</span></div>
          @endif
        </div>
      </div>

      <div class="col-lg-6">
        <div class="p-4 bg-white rounded-4 border">
          <div class="fw-semibold">Pourquoi nous choisir</div>
          <div class="text-muted small mb-3">Engagements simples et clairs.</div>
          <div class="row g-3">
            <div class="col-md-4">
              <div class="fw-semibold text-brand">Rapide</div>
              <div class="small text-muted">Réponse sous 24h</div>
            </div>
            <div class="col-md-4">
              <div class="fw-semibold text-brand">Propre</div>
              <div class="small text-muted">Chantier respecté</div>
            </div>
            <div class="col-md-4">
              <div class="fw-semibold text-brand">Garanti</div>
              <div class="small text-muted">Travail durable</div>
            </div>
          </div>
        </div>

        <div class="mt-3 p-4 bg-white rounded-4 border">
          <div class="fw-semibold mb-1">Zone d’intervention</div>
          <div class="text-muted small">{{ $tenant->service_area ?? 'Votre ville et alentours.' }}</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
      <div>
        <h2 class="h3 fw-bold mb-1">Services</h2>
        <div class="text-muted">Prestations principales.</div>
      </div>
      <a href="{{ route('public.services') }}" class="text-decoration-none">Tout voir</a>
    </div>

    @php
      $services = $tenant->services_list ?? ['Dépannage / urgence','Installation / rénovation','Entretien & maintenance'];
    @endphp

    <div class="row g-3">
      @foreach($services as $s)
      <div class="col-md-4">
        <div class="p-4 border rounded-4 h-100">
          <div class="fw-semibold">{{ $s }}</div>
          <div class="small text-muted mt-1">Conseil, devis, intervention soignée.</div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="mt-4">
      <a class="btn btn-brand text-white" href="{{ route('public.contact') }}">Devis gratuit</a>
    </div>
  </div>
</section>
@endsection
