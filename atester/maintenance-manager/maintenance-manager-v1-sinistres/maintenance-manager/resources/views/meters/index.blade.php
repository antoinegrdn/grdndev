@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Compteurs</h1>
  @can('create', App\Models\Meter::class)
    <a class="btn btn-primary" href="{{ route('meters.create') }}">+ Ajouter un compteur</a>
  @endcan
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Type</th>
          <th>Unité</th>
          <th>Localisation</th>
          <th>Actif</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($meters as $m)
        <tr>
          <td class="fw-semibold">
            <a class="text-decoration-none" href="{{ route('meters.readings.index', $m) }}">
              {{ $m->name }}
            </a>
          </td>
          <td>
            @php
              $badge = match($m->type) {
                'water' => 'info',
                'electricity' => 'warning',
                'gas' => 'secondary',
                default => 'dark',
              };
              $label = match($m->type) {
                'water' => 'Eau',
                'electricity' => 'Électricité',
                'gas' => 'Gaz',
                default => $m->type,
              };
            @endphp
            <span class="badge bg-{{ $badge }}">{{ $label }}</span>
          </td>
          <td class="text-muted">{{ $m->unit }}</td>
          <td class="text-muted">{{ $m->location_note }}</td>
          <td>{!! $m->is_active ? '<span class="badge bg-success">Oui</span>' : '<span class="badge bg-secondary">Non</span>' !!}</td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('meters.readings.index',$m) }}">Relevés</a>

            @can('update',$m)
              <a class="btn btn-sm btn-outline-secondary" href="{{ route('meters.edit',$m) }}">Modifier</a>
            @endcan

            @can('delete',$m)
              <form class="d-inline" method="POST" action="{{ route('meters.destroy',$m) }}" onsubmit="return confirm('Supprimer ce compteur ?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </form>
            @endcan
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">{{ $meters->links() }}</div>
@endsection
