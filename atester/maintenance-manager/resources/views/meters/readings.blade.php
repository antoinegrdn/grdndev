@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
  <div>
    <h1 class="h4 mb-1">Relevés — {{ $meter->name }}</h1>
    <div class="text-muted">
      Type : <span class="fw-semibold">{{ $meter->type }}</span>
      @if($meter->unit) • Unité : <span class="fw-semibold">{{ $meter->unit }}</span> @endif
      @if($meter->location_note) • {{ $meter->location_note }} @endif
    </div>
  </div>
  <a class="btn btn-outline-secondary" href="{{ route('meters.index') }}">← Compteurs</a>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card p-3">
      <div class="fw-semibold mb-2">Ajouter un relevé</div>

      <form method="POST" action="{{ route('meters.readings.store', $meter) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-2">
          <label class="form-label">Date *</label>
          <input class="form-control" type="date" name="read_at" value="{{ old('read_at', now()->toDateString()) }}" required>
        </div>

        <div class="mb-2">
          <label class="form-label">Valeur *</label>
          <input class="form-control" type="number" step="0.001" name="value" value="{{ old('value') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Photo (optionnel)</label>
          <input class="form-control" type="file" name="photo" accept="image/*">
          <div class="form-text">Max 4 Mo. Utile pour preuve.</div>
        </div>

        @can('create', App\Models\MeterReading::class)
          <button class="btn btn-primary w-100">Ajouter</button>
        @else
          <div class="alert alert-warning mb-0">Droits insuffisants.</div>
        @endcan
      </form>
    </div>

    @if(!is_null($meter->alert_delta_threshold))
      <div class="alert alert-info mt-3 mb-0">
        Seuil alerte delta : <span class="fw-semibold">{{ $meter->alert_delta_threshold }}</span>
      </div>
    @endif
  </div>

  <div class="col-lg-8">
    <div class="card p-3">
      <div class="fw-semibold mb-2">Historique</div>

      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>Date</th>
              <th class="text-end">Valeur</th>
              <th class="text-end">Delta</th>
              <th>Preuve</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
          @forelse($readings as $r)
            @php
              $isAlert = !is_null($meter->alert_delta_threshold)
                && !is_null($r->delta_from_prev)
                && $r->delta_from_prev > (float)$meter->alert_delta_threshold;
            @endphp
            <tr class="{{ $isAlert ? 'table-warning' : '' }}">
              <td class="fw-semibold">{{ $r->read_at->format('d/m/Y') }}</td>
              <td class="text-end">{{ $r->value }} <span class="text-muted">{{ $meter->unit }}</span></td>
              <td class="text-end">
                @if(is_null($r->delta_from_prev))
                  <span class="text-muted">—</span>
                @else
                  <span class="{{ $isAlert ? 'fw-bold' : '' }}">{{ $r->delta_from_prev }}</span>
                @endif
              </td>
              <td>
                @if($r->photo_path)
                  <a class="btn btn-sm btn-outline-secondary" target="_blank" href="{{ asset('storage/'.$r->photo_path) }}">Voir</a>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td class="text-end">
                @can('delete', $r)
                  <form class="d-inline" method="POST" action="{{ route('meters.readings.destroy', [$meter, $r]) }}"
                        onsubmit="return confirm('Supprimer ce relevé ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                  </form>
                @else
                  <span class="text-muted">—</span>
                @endcan
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-muted">Aucun relevé.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-3">{{ $readings->links() }}</div>
    </div>
  </div>
</div>
@endsection
