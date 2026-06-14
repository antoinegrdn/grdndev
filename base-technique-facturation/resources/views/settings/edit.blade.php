@extends('layouts.app')

@section('title', 'Paramètres entreprise')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Paramètres entreprise</h1>
  <a class="btn btn-outline-secondary" href="{{ route('documents.index') }}">Retour</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <h2 class="h5 mb-3">Identité</h2>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nom de l’entreprise</label>
          <input class="form-control" name="name" value="{{ old('name', $tenant->name) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input class="form-control" name="email" type="email" value="{{ old('email', $tenant->email) }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">Téléphone</label>
          <input class="form-control" name="phone" value="{{ old('phone', $tenant->phone) }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">SIRET</label>
          <input class="form-control" name="siret" value="{{ old('siret', $tenant->siret) }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">TVA</label>
          <input class="form-control" name="vat_number" value="{{ old('vat_number', $tenant->vat_number) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">Adresse</label>
          <input class="form-control" name="address_line1" value="{{ old('address_line1', $tenant->address_line1) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Code postal</label>
          <input class="form-control" name="postal_code" value="{{ old('postal_code', $tenant->postal_code) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Ville</label>
          <input class="form-control" name="city" value="{{ old('city', $tenant->city) }}">
        </div>
      </div>

      <hr class="my-4">

      <h2 class="h5 mb-3">Site vitrine</h2>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Titre (Hero)</label>
          <input class="form-control" name="hero_title" value="{{ old('hero_title', $tenant->hero_title) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">Sous-titre (Hero)</label>
          <input class="form-control" name="hero_subtitle" value="{{ old('hero_subtitle', $tenant->hero_subtitle) }}">
        </div>

        <div class="col-md-6">
          <label class="form-label">Zone d’intervention</label>
          <input class="form-control" name="service_area" value="{{ old('service_area', $tenant->service_area) }}">
          <div class="form-text">Ex: Cannes, Antibes, Nice et alentours</div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Logo</label>
          <input class="form-control" type="file" name="logo" accept="image/*">
          @if($tenant->logo_path)
            <div class="form-text">
              Actuel : <a target="_blank" href="{{ asset('storage/'.$tenant->logo_path) }}">Voir le logo</a>
            </div>
          @endif
        </div>

        <div class="col-12">
          <label class="form-label">Texte “À propos”</label>
          <textarea class="form-control" name="about_text" rows="5">{{ old('about_text', $tenant->about_text) }}</textarea>
        </div>

        <div class="col-md-4">
          <label class="form-label">Couleur principale</label>
          <input class="form-control" name="theme_primary" value="{{ old('theme_primary', $tenant->theme_primary) }}" placeholder="#0d6efd">
        </div>
        <div class="col-md-4">
          <label class="form-label">Couleur secondaire</label>
          <input class="form-control" name="theme_secondary" value="{{ old('theme_secondary', $tenant->theme_secondary) }}" placeholder="#0b5ed7">
        </div>
        <div class="col-md-4">
          <label class="form-label">Fond clair</label>
          <input class="form-control" name="theme_bg_soft" value="{{ old('theme_bg_soft', $tenant->theme_bg_soft) }}" placeholder="#f6f9ff">
        </div>

        @php
          $servicesListText = old('services_list_text', is_array($tenant->services_list) ? implode("\n", $tenant->services_list) : '');
          $projectsText = old('projects_list_text', is_array($tenant->projects_list) ? implode("\n", array_map(fn($p)=> ($p['title'] ?? ''), $tenant->projects_list)) : '');
          $servicesDetailedText = old(
            'services_detailed_text',
            is_array($tenant->services_detailed)
              ? implode("\n", array_map(fn($s)=> ($s['title'] ?? '').' | '.($s['desc'] ?? ''), $tenant->services_detailed))
              : ''
          );
        @endphp

        <div class="col-md-6">
          <label class="form-label">Services (liste)</label>
          <textarea class="form-control" name="services_list_text" rows="5" placeholder="Un service par ligne">{{ $servicesListText }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="form-label">Services (détaillés)</label>
          <textarea class="form-control" name="services_detailed_text" rows="5" placeholder="Format: Titre | Description (1 par ligne)">{{ $servicesDetailedText }}</textarea>
        </div>

        <div class="col-12">
          <label class="form-label">Réalisations (titres)</label>
          <textarea class="form-control" name="projects_list_text" rows="4" placeholder="Une réalisation par ligne">{{ $projectsText }}</textarea>
          <div class="form-text">Version simple V1 (titres). On pourra faire une vraie galerie ensuite.</div>
        </div>

      </div>

      <div class="d-flex justify-content-end mt-4">
        <button class="btn btn-primary" type="submit">Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<div class="mt-3">
  <div class="alert alert-info mb-0">
    Astuce : le site vitrine lit directement ces champs. Tu changes ici, et le public se met à jour sans toucher au code.
  </div>
</div>
@endsection
