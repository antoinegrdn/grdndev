@extends('layouts.public')
@section('title', $tenant->name.' - Réalisations')

@section('content')
<section class="bg-soft">
  <div class="container py-5">
    <h1 class="h3 fw-bold mb-1">Réalisations</h1>
    <p class="text-muted mb-0">Quelques exemples de chantiers / interventions.</p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    @php
      $projects = $tenant->projects_list ?? [
        ['title' => 'Intervention rapide', 'desc' => 'Diagnostic et réparation.'],
        ['title' => 'Rénovation complète', 'desc' => 'Remplacement et optimisation.'],
        ['title' => 'Installation', 'desc' => 'Pose et mise en service.'],
      ];
    @endphp

    <div class="row g-3">
      @foreach($projects as $p)
      <div class="col-md-4">
        <div class="p-4 border rounded-4 h-100">
          <div class="fw-semibold">{{ $p['title'] }}</div>
          <div class="text-muted small mt-2">{{ $p['desc'] }}</div>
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
