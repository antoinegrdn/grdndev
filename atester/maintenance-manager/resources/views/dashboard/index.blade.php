@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 mb-1">Dashboard</h1>
    <div class="text-muted">Vue d’ensemble : stock + compteurs + activité récente</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="{{ route('warehouses.index') }}">Stocks</a>
    <a class="btn btn-outline-secondary" href="{{ route('items.index') }}">Articles</a>
    <a class="btn btn-outline-secondary" href="{{ route('meters.index') }}">Compteurs</a>
  </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-3">
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted small">Stocks</div>
      <div class="fs-4 fw-bold">{{ $kpi['warehouses'] }}</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted small">Articles</div>
      <div class="fs-4 fw-bold">{{ $kpi['items'] }}</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted small">Compteurs</div>
      <div class="fs-4 fw-bold">{{ $kpi['meters'] }}</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted small">Mouvements (30j)</div>
      <div class="fs-4 fw-bold">{{ $kpi['movements_30d'] }}</div>
    </div>
  </div>
</div>

<div class="row g-3">
  {{-- Stocks bas --}}
  <div class="col-lg-6">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="fw-semibold">Stocks sous seuil</div>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('warehouses.index') }}">Gérer</a>
      </div>

      @if($lowStockLevels->isEmpty())
        <div class="text-muted">Aucun stock sous seuil 🎉</div>
      @else
        <div class="table-responsive">
          <table class="table mb-0">
            <thead>
              <tr>
                <th>Stock</th>
                <th>Article</th>
                <th class="text-end">Qté</th>
                <th class="text-end">Seuil</th>
              </tr>
            </thead>
            <tbody>
              @foreach($lowStockLevels as $lvl)
                @php
                  $threshold = $lvl->low_stock_threshold ?? $lvl->item->default_low_stock_threshold;
                @endphp
                <tr class="table-warning">
                  <td class="fw-semibold">
                    <a class="text-decoration-none" href="{{ route('warehouses.show', $lvl->warehouse) }}">
                      {{ $lvl->warehouse->name }}
                    </a>
                  </td>
                  <td>{{ $lvl->item->name }}</td>
                  <td class="text-end">{{ $lvl->quantity }} <span class="text-muted">{{ $lvl->item->unit }}</span></td>
                  <td class="text-end">{{ $threshold }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

  {{-- Alertes compteurs --}}
  <div class="col-lg-6">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="fw-semibold">Alertes compteurs (delta)</div>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('meters.index') }}">Voir compteurs</a>
      </div>

      @if($meterAlerts->isEmpty())
        <div class="text-muted">Aucune alerte détectée.</div>
      @else
        <div class="table-responsive">
          <table class="table mb-0">
            <thead>
              <tr>
                <th>Compteur</th>
                <th>Date</th>
                <th class="text-end">Delta</th>
                <th class="text-end">Seuil</th>
              </tr>
            </thead>
            <tbody>
              @foreach($meterAlerts as $a)
                @php
                  /** @var \App\Models\Meter $m */
                  $m = $a['meter'];
                  /** @var \App\Models\MeterReading $r */
                  $r = $a['reading'];
                @endphp
                <tr class="table-warning">
                  <td class="fw-semibold">
                    <a class="text-decoration-none" href="{{ route('meters.readings.index', $m) }}">
                      {{ $m->name }}
                    </a>
                  </td>
                  <td>{{ $r->read_at->format('d/m/Y') }}</td>
                  <td class="text-end fw-bold">{{ $r->delta_from_prev }} <span class="text-muted">{{ $m->unit }}</span></td>
                  <td class="text-end">{{ $m->alert_delta_threshold }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

  {{-- Derniers mouvements --}}
  <div class="col-lg-8">
    <div class="card p-3">
      <div class="fw-semibold mb-2">Derniers mouvements de stock</div>

      @if($recentMovements->isEmpty())
        <div class="text-muted">Aucun mouvement.</div>
      @else
        <div class="table-responsive">
          <table class="table mb-0">
            <thead>
              <tr>
                <th>Date</th>
                <th>Stock</th>
                <th>Article</th>
                <th>Type</th>
                <th class="text-end">Avant</th
