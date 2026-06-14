@extends('layouts.app')
@section('title', 'Biens')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3">Biens</h1><a class="btn btn-primary" href="{{ route('properties.create') }}">Ajouter un bien</a></div>
<div class="card p-3"><div class="table-responsive"><table class="table">
    <thead><tr><th>Nom</th><th>Ville</th><th>Capacite</th><th></th></tr></thead>
    <tbody>@forelse($properties as $property)<tr><td><strong>{{ $property->name }}</strong><div class="small text-muted">{{ $property->address }}</div></td><td>{{ $property->city }}</td><td>{{ $property->capacity }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('properties.show', $property) }}">Voir</a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('properties.edit', $property) }}">Modifier</a></td></tr>@empty<tr><td colspan="4" class="text-muted">Aucun bien.</td></tr>@endforelse</tbody>
</table></div>{{ $properties->links() }}</div>
@endsection
