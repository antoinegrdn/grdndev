@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Biens</h1>
        <div class="subtitle">Gestion de votre parc locatif</div>
    </div>
    <a class="btn btn-primary" href="{{ route('properties.create') }}">+ Nouveau bien</a>
</div>

<form class="card p-3 mb-3" method="GET">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Recherche</label>
            <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Nom, ville, type...">
        </div>

        <div class="col-md-3">
            <label class="form-label">Actif</label>
            <select class="form-select" name="active">
                <option value="">Tous</option>
                <option value="1" @selected(request('active') === '1')>Oui</option>
                <option value="0" @selected(request('active') === '0')>Non</option>
            </select>
        </div>

        <div class="col-md-3 actions-inline">
            <button class="btn btn-outline-primary">Filtrer</button>
            <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Nom</th>
                <th>Type</th>
                <th>Ville</th>
                <th>Surface</th>
                <th>Statut</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($properties as $property)
                <tr>
                    <td><a href="{{ route('properties.show', $property) }}">{{ $property->name }}</a></td>
                    <td>{{ $property->type }}</td>
                    <td>{{ $property->city ?: '-' }}</td>
                    <td>{{ $property->surface_m2 ? number_format($property->surface_m2, 2, ',', ' ') . ' m²' : '-' }}</td>
                    <td>
                        @if($property->is_active)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-secondary">Inactif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                        <form method="POST" action="{{ route('properties.destroy', $property) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer ce bien ?">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-row">Aucun bien trouvé.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $properties->links() }}</div>
@endsection