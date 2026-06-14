@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Sinistres</h1>
    <div class="text-muted">Liste et suivi</div>
  </div>
  <a class="btn btn-primary" href="{{ route('incidents.create') }}">+ Nouveau sinistre</a>
</div>

<form class="card p-3 mb-3" method="GET" action="{{ route('incidents.index') }}">
  <div class="row g-2 align-items-end">
    <div class="col-md-4">
      <label class="form-label">Localisation</label>
      <select class="form-select" name="location_id">
        <option value="">Toutes</option>
        @foreach($locations as $loc)
          <option value="{{ $loc->id }}" @selected((int)$locationId === (int)$loc->id)>{{ $loc->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label d-flex justify-content-between align-items-center">
        <span>Statut</span>

        @php
          $badgeClass = match($status) {
              'en_attente' => 'bg-warning text-dark',
              'en_cours' => 'bg-primary',
              'fait' => 'bg-success',
              'fait_par_entreprise' => 'bg-dark',
              default => null,
          };
          $badgeLabel = $status ? str_replace('_',' ', ucfirst($status)) : null;
        @endphp

        @if($badgeClass)
          <span class="badge rounded-pill {{ $badgeClass }}">{{ $badgeLabel }}</span>
        @endif
      </label>

      <select class="form-select" name="status">
        <option value="">Tous</option>
        <option value="en_attente" @selected($status==='en_attente')>En attente</option>
        <option value="en_cours" @selected($status==='en_cours')>En cours</option>
        <option value="fait" @selected($status==='fait')>Fait</option>
        <option value="fait_par_entreprise" @selected($status==='fait_par_entreprise')>Fait par entreprise</option>
      </select>
    </div>

    <div class="col-md-2">
      <button class="btn btn-outline-secondary w-100">Filtrer</button>
    </div>

    <div class="col-md-2">
      <a class="btn btn-outline-light border w-100" href="{{ route('incidents.index') }}">Reset</a>
    </div>
  </div>
</form>

<div class="card p-3">
  @if($incidents->isEmpty())
    <div class="text-muted">Aucun sinistre.</div>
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
          @foreach($incidents as $i)
            @php
              $statusClass = match($i->status) {
                  \App\Models\Incident::STATUS_EN_ATTENTE => 'bg-warning text-dark',
                  \App\Models\Incident::STATUS_EN_COURS => 'bg-primary',
                  \App\Models\Incident::STATUS_FAIT => 'bg-success',
                  \App\Models\Incident::STATUS_FAIT_PAR_ENTREPRISE => 'bg-dark',
                  default => 'bg-secondary',
              };
              $statusLabel = str_replace('_',' ', ucfirst($i->status));
            @endphp

            <tr>
              <td class="fw-semibold">{{ $i->ref }}</td>
              <td>{{ $i->location?->name }}</td>
              <td>{{ $i->zone }}</td>
              <td>
                <span class="badge rounded-pill {{ $statusClass }}">{{ $statusLabel }}</span>
              </td>
              <td class="text-muted">{{ $i->created_at->format('d/m/Y H:i') }}</td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('incidents.show', $i) }}">Ouvrir</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-3">
{{ $incidents->onEachSide(0)->links('pagination::simple-bootstrap-5') }}
    </div>
  @endif
</div>
@endsection
