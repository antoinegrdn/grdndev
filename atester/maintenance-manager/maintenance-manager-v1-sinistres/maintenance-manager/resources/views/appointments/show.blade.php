@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <a class="btn btn-sm btn-outline-secondary mb-2" href="{{ route('appointments.index') }}">&larr; Retour</a>
    <h1 class="h4 mb-0">{{ $appointment->title }}</h1>
    <div class="mt-1">
      <span class="badge {{ $badges[$appointment->status] ?? 'bg-secondary' }}">
        {{ $statuts[$appointment->status] ?? $appointment->status }}
      </span>
    </div>
  </div>
  @if(auth()->user()->isAgent())
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('appointments.edit', $appointment) }}">Modifier</a>
  @endif
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card p-3">
      <div class="fw-semibold mb-3">Détails</div>
      <dl class="row mb-0">
        <dt class="col-sm-4 text-muted">Début</dt>
        <dd class="col-sm-8">{{ $appointment->start_at->format('d/m/Y à H:i') }}</dd>

        @if($appointment->end_at)
          <dt class="col-sm-4 text-muted">Fin</dt>
          <dd class="col-sm-8">{{ $appointment->end_at->format('d/m/Y à H:i') }}</dd>
        @endif

        <dt class="col-sm-4 text-muted">Entreprise</dt>
        <dd class="col-sm-8">
          @if($appointment->company)
            <a href="{{ route('companies.show', $appointment->company) }}">{{ $appointment->company->name }}</a>
          @else —
          @endif
        </dd>

        <dt class="col-sm-4 text-muted">Localisation</dt>
        <dd class="col-sm-8">{{ $appointment->location?->name ?? '—' }}</dd>

        <dt class="col-sm-4 text-muted">Créé par</dt>
        <dd class="col-sm-8">{{ $appointment->creator?->name ?? '—' }}</dd>
      </dl>
    </div>
  </div>

  @if($appointment->description)
    <div class="col-md-6">
      <div class="card p-3">
        <div class="fw-semibold mb-2">Notes</div>
        <div class="text-muted" style="white-space:pre-wrap">{{ $appointment->description }}</div>
      </div>
    </div>
  @endif
</div>
@endsection
