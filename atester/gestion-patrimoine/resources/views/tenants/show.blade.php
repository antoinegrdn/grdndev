@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">{{ $tenant->full_name }}</h1>
        <div class="subtitle">Fiche locataire</div>
    </div>

    <div class="actions-inline">
        <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-outline-secondary">Modifier</a>
        <a href="{{ route('leases.create') }}" class="btn btn-primary">+ Nouveau bail</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-3">
            <h2 class="h5">Informations</h2>
            <div><strong>Email :</strong> {{ $tenant->email ?: '-' }}</div>
            <div><strong>Téléphone :</strong> {{ $tenant->phone ?: '-' }}</div>
            <div><strong>Date de naissance :</strong> {{ $tenant->birthdate ? $tenant->birthdate->format('d/m/Y') : '-' }}</div>

            <hr>

            <div><strong>Adresse actuelle :</strong></div>
            <div class="text-muted">{{ $tenant->current_address ?: 'Non renseignée.' }}</div>

            <hr>

            <div><strong>Notes :</strong></div>
            <div class="text-muted">{{ $tenant->notes ?: 'Aucune note.' }}</div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card section-card">
            <div class="card-header">Baux liés</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Bien</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Statut</th>
                        <th class="text-end">Loyer total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($tenant->leases as $lease)
                        <tr>
                            <td><a href="{{ route('leases.show', $lease) }}">{{ $lease->property->name ?? '-' }}</a></td>
                            <td>{{ $lease->start_date->format('d/m/Y') }}</td>
                            <td>{{ $lease->end_date ? $lease->end_date->format('d/m/Y') : '-' }}</td>
                            <td>{{ $lease->status }}</td>
                            <td class="text-end">{{ number_format($lease->monthly_total, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">Aucun bail lié.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection