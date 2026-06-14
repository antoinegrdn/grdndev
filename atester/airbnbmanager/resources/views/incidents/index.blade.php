@extends('layouts.app')
@section('title', 'Incidents')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Incidents</h1><a class="btn btn-primary" href="{{ route('incidents.create') }}">Ajouter</a></div>
<div class="card p-3"><table class="table"><thead><tr><th>Titre</th><th>Bien</th><th>Priorite</th><th>Statut</th><th></th></tr></thead><tbody>@forelse($incidents as $incident)<tr><td>{{ $incident->title }}</td><td>{{ $incident->property->name }}</td><td>{{ $incident->priority }}</td><td>{{ $incident->status }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('incidents.show', $incident) }}">Voir</a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('incidents.edit', $incident) }}">Modifier</a></td></tr>@empty<tr><td colspan="5" class="text-muted">Aucun incident.</td></tr>@endforelse</tbody></table>{{ $incidents->links() }}</div>
@endsection
