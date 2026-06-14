@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 mb-1">Localisations</h1>
    <div class="text-muted">Créer les lieux (bâtiments / sites)</div>
  </div>
  <a class="btn btn-primary" href="{{ route('locations.create') }}">+ Ajouter</a>
</div>

<div class="card p-3">
  @if($locations->isEmpty())
    <div class="text-muted">Aucune localisation.</div>
  @else
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead>
          <tr>
            <th>Nom</th>
            <th>Adresse</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($locations as $loc)
            <tr>
              <td class="fw-semibold">{{ $loc->name }}</td>
              <td class="text-muted">{{ $loc->address }}</td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('locations.edit', $loc) }}">Modifier</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
