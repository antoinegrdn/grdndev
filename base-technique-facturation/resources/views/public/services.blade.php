@extends('layouts.public')
@section('title', $tenant->name.' - Services')

@section('content')
<section class="bg-soft">
  <div class="container py-5">
    <h1 class="h3 fw-bold mb-1">Services</h1>
    <p class="text-muted mb-0">Des prestations claires, adaptées à votre besoin.</p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    @php
      $services = $tenant->services_detailed ?? [
        ['title' => 'Dépannage', 'desc' => 'Diagnostic, réparation, intervention rapide.'],
        ['title' => 'Installation', 'desc' => 'Pose, raccordements, mise en service.'],
        ['title' => 'Rénovation', 'desc' => 'Remise aux normes, remplacement, optimisation.'],
      ];
    @endphp

    <div class="row g-3">
      @foreach($services as $s)
      <div class="col-md-4">
        <div class="p-4 border rounded-4 h-100">
          <div class="fw-semibold">{{ $s['title'] }}</div>
          <div class="text-muted small mt-2">{{ $s['desc'] }}</div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="mt-4">
      <a class="btn btn-brand text-white" href="{{ route('public.contact') }}">Demander un devis</a>
    </div>
  </div>
</section>
@endsection
