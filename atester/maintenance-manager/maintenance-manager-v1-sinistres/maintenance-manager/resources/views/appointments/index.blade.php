@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Calendrier</h1>
    <div class="text-muted">Planning des rendez-vous</div>
  </div>
  @if(auth()->user()->isAgent())
    <a class="btn btn-primary" href="{{ route('appointments.create') }}">+ Nouveau RDV</a>
  @endif
</div>

<form class="card p-3 mb-3" method="GET" action="{{ route('appointments.index') }}">
  <div class="row g-2 align-items-end">
    <div class="col-md-2">
      <label class="form-label">Mois</label>
      <input type="month" name="mois" class="form-control" value="{{ $mois }}">
    </div>
    <div class="col-md-3">
      <label class="form-label">Entreprise</label>
      <select name="company_id" class="form-select">
        <option value="">Toutes</option>
        @foreach($companies as $c)
          <option value="{{ $c->id }}" @selected((int)$companyId === (int)$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Localisation</label>
      <select name="location_id" class="form-select">
        <option value="">Toutes</option>
        @foreach($locations as $loc)
          <option value="{{ $loc->id }}" @selected((int)$locationId === (int)$loc->id)>{{ $loc->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Statut</label>
      <select name="status" class="form-select">
        <option value="">Tous</option>
        @foreach($statuts as $val => $label)
          <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-auto">
      <button class="btn btn-outline-secondary">Filtrer</button>
    </div>
  </div>
</form>

@php
  $badgeMap = \App\Models\Appointment::STATUT_BADGES;
@endphp

<div class="card">
  @if($appointments->isEmpty())
    <div class="p-4 text-muted">Aucun rendez-vous pour ce mois.</div>
  @else
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Date / Heure</th>
            <th>Titre</th>
            <th>Entreprise</th>
            <th>Localisation</th>
            <th>Statut</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($appointments as $appt)
            <tr>
              <td class="text-nowrap">
                <div class="fw-semibold">{{ $appt->start_at->format('d/m/Y') }}</div>
                <div class="text-muted small">{{ $appt->start_at->format('H:i') }}
                  @if($appt->end_at) → {{ $appt->end_at->format('H:i') }} @endif
                </div>
              </td>
              <td class="fw-semibold">{{ $appt->title }}</td>
              <td>{{ $appt->company?->name ?? '—' }}</td>
              <td>{{ $appt->location?->name ?? '—' }}</td>
              <td>
                <span class="badge {{ $badgeMap[$appt->status] ?? 'bg-secondary' }}">
                  {{ $statuts[$appt->status] ?? $appt->status }}
                </span>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('appointments.show', $appt) }}">Ouvrir</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
