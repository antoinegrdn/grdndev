@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Baux</h1>
        <div class="subtitle">Gestion des contrats de location</div>
    </div>
    <a class="btn btn-primary" href="{{ route('leases.create') }}">+ Nouveau bail</a>
</div>

<form class="card p-3 mb-3" method="GET">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Statut</label>
            <select class="form-select" name="status">
                <option value="">Tous</option>
                <option value="draft" @selected(request('status') === 'draft')>Brouillon</option>
                <option value="active" @selected(request('status') === 'active')>Actif</option>
                <option value="ended" @selected(request('status') === 'ended')>Terminé</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">ID Bien</label>
            <input class="form-control" name="property_id" value="{{ request('property_id') }}">
        </div>

        <div class="col-md-3 actions-inline">
            <button class="btn btn-outline-primary">Filtrer</button>
            <a href="{{ route('leases.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Bien</th>
                <th>Locataire</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Statut</th>
                <th class="text-end">Loyer total</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($leases as $lease)
                <tr>
                    <td>{{ $lease->property->name ?? '-' }}</td>
                    <td><a href="{{ route('leases.show', $lease) }}">{{ $lease->tenant->full_name ?? '-' }}</a></td>
                    <td>{{ $lease->start_date->format('d/m/Y') }}</td>
                    <td>{{ $lease->end_date ? $lease->end_date->format('d/m/Y') : '-' }}</td>
                    <td>{{ $lease->status }}</td>
                    <td class="text-end">{{ number_format($lease->monthly_total, 2, ',', ' ') }} €</td>
                    <td class="text-end">
                        <a href="{{ route('leases.edit', $lease) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                        <form method="POST" action="{{ route('leases.destroy', $lease) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer ce bail ?">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">Aucun bail trouvé.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $leases->links() }}</div>
@endsection