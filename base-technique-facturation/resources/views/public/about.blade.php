@extends('layouts.public')
@section('title', $tenant->name.' - À propos')

@section('content')
<section class="bg-soft">
  <div class="container py-5">
    <h1 class="h3 fw-bold mb-1">À propos</h1>
    <p class="text-muted mb-0">Une entreprise locale, un travail sérieux.</p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="p-4 border rounded-4">
          <div class="fw-semibold mb-2">Notre approche</div>
          <div class="text-muted">
            {!! nl2br(e($tenant->about_text ?? "Nous privilégions la qualité, la transparence et le respect des délais.\nChaque intervention commence par un diagnostic clair et un devis détaillé.")) !!}
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="p-4 border rounded-4">
          <div class="fw-semibold mb-2">Informations</div>
          <div class="small text-muted">
            @if($tenant->siret) SIRET : {{ $tenant->siret }}<br>@endif
            @if($tenant->vat_number) TVA : {{ $tenant->vat_number }}<br>@endif
            Zone : {{ $tenant->service_area ?? '—' }}<br>
            @if($tenant->phone) Téléphone : {{ $tenant->phone }}<br>@endif
            @if($tenant->email) Email : {{ $tenant->email }}<br>@endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
