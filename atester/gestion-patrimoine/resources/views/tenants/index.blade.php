@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Locataires</h1>
        <div class="subtitle">Fiches locataires et suivi</div>
    </div>
    <a class="btn btn-primary" href="{{ route('tenants.create') }}">+ Nouveau locataire</a>
</div>

<form class="card p-3 mb-3" method="GET">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Recherche</label>
            <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Nom, email, téléphone...">
        </div>

        <div class="col-md-3 actions-inline">
            <button class="btn btn-outline-primary">Filtrer</button>
            <a href="{{ route('tenants.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Date de naissance</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($tenants as $tenant)
                <tr>
                    <td><a href="{{ route('tenants.show', $tenant) }}">{{ $tenant->full_name }}</a></td>
                    <td>{{ $tenant->email ?: '-' }}</td>
                    <td>{{ $tenant->phone ?: '-' }}</td>
                    <td>{{ $tenant->birthdate ? $tenant->birthdate->format('d/m/Y') : '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                        <form method="POST" action="{{ route('tenants.destroy', $tenant) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer ce locataire ?">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-row">Aucun locataire trouvé.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $tenants->links() }}</div>
@endsection