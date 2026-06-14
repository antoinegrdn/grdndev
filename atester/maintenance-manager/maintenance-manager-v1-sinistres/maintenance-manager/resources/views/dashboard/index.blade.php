@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Dashboard</h1>
    <div class="text-muted">Vue d’ensemble des sinistres</div>
  </div>

  <div class="d-flex gap-2">
    <a class="btn btn-primary" href="{{ route('incidents.create') }}">+ Nouveau sinistre</a>
  </div>
</div>

<form class="card p-3 mb-3" method="GET" action="{{ route('dashboard') }}">
  <div class="row g-2 align-items-end">
    <div class="col-md-4">
      <label class="form-label">Filtrer par localisation</label>
      <select class="form-select" name="location_id">
        <option value="">Toutes</option>
        @foreach($locations as $loc)
          <option value="{{ $loc->id }}" @selected((int)$locationId === (int)$loc->id)>{{ $loc->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-outline-secondary w-100">Appliquer</button>
    </div>
  </div>
</form>

<div class="row g-3 mb-3">
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted small">En attente</div>
      <div class="fs-4 fw-bold">{{ $kpi['en_attente'] }}</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted small">En cours</div>
      <div class="fs-4 fw-bold">{{ $kpi['en_cours'] }}</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted small">Fait</div>
      <div class="fs-4 fw-bold">{{ $kpi['fait'] }}</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted small">Fait par entreprise</div>
      <div class="fs-4 fw-bold">{{ $kpi['fait_par_entreprise'] }}</div>
    </div>
  </div>
</div>

<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <div class="fw-semibold">Derniers sinistres</div>
    <a class="btn btn-sm btn-outline-secondary" href="{{ route('incidents.index') }}">Voir tout</a>
  </div>

  @if($latest->isEmpty())
    <div class="text-muted">Aucun sinistre pour l’instant.</div>
  @else
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead>
          <tr>
            <th>Réf</th>
            <th>Localisation</th>
            <th>Zone</th>
            <th>Statut</th>
            <th>Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($latest as $i)
            <tr>
              <td class="fw-semibold">{{ $i->ref }}</td>
              <td>{{ $i->location?->name }}</td>
              <td>{{ $i->zone }}</td>
              <td><span class="badge bg-secondary">{{ $i->status }}</span></td>
              <td class="text-muted">{{ $i->created_at->format('d/m/Y H:i') }}</td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('incidents.show', $i) }}">Ouvrir</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
