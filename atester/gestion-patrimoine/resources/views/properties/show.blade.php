@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">{{ $property->name }}</h1>
        <div class="subtitle">{{ $property->type }} · {{ $property->city ?: 'Ville non renseignée' }}</div>
    </div>

    <div class="actions-inline">
        <a href="{{ route('properties.edit', $property) }}" class="btn btn-outline-secondary">Modifier</a>
        <a href="{{ route('leases.create') }}" class="btn btn-primary">+ Nouveau bail</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-3">
            <h2 class="h5">Informations</h2>

            <div><strong>Adresse :</strong> {{ $property->address_line1 ?: '-' }}</div>
            <div><strong>Complément :</strong> {{ $property->address_line2 ?: '-' }}</div>
            <div><strong>Code postal :</strong> {{ $property->postal_code ?: '-' }}</div>
            <div><strong>Ville :</strong> {{ $property->city ?: '-' }}</div>
            <div><strong>Pays :</strong> {{ $property->country ?: '-' }}</div>
            <div><strong>Surface :</strong> {{ $property->surface_m2 ? number_format($property->surface_m2, 2, ',', ' ') . ' m²' : '-' }}</div>
            <div><strong>Pièces :</strong> {{ $property->rooms ?: '-' }}</div>
            <div><strong>Meublé :</strong> {{ $property->furnished ? 'Oui' : 'Non' }}</div>
            <div><strong>Statut :</strong> {{ $property->is_active ? 'Actif' : 'Inactif' }}</div>

            <hr>

            <div><strong>Notes :</strong></div>
            <div class="text-muted">{{ $property->notes ?: 'Aucune note.' }}</div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card section-card mb-3">
            <div class="card-header">Baux liés</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Locataire</th>
                        <th>Début</th>
                        <th>Statut</th>
                        <th class="text-end">Loyer total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($property->leases as $lease)
                        <tr>
                            <td><a href="{{ route('leases.show', $lease) }}">{{ $lease->tenant->full_name }}</a></td>
                            <td>{{ $lease->start_date->format('d/m/Y') }}</td>
                            <td>{{ $lease->status }}</td>
                            <td class="text-end">{{ number_format($lease->monthly_total, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-row">Aucun bail lié.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card section-card mb-3">
            <div class="card-header">Dernières charges</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Libellé</th>
                        <th>Catégorie</th>
                        <th class="text-end">Montant</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($property->expenses as $expense)
                        <tr>
                            <td><a href="{{ route('expenses.show', $expense) }}">{{ $expense->expense_date->format('d/m/Y') }}</a></td>
                            <td>{{ $expense->label }}</td>
                            <td>{{ $expense->category }}</td>
                            <td class="text-end">{{ number_format($expense->amount, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-row">Aucune charge.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card section-card">
            <div class="card-header">Derniers documents</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($property->documents as $document)
                        <tr>
                            <td><a href="{{ route('documents.show', $document) }}">{{ $document->name }}</a></td>
                            <td>{{ $document->type }}</td>
                            <td>{{ $document->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">Aucun document.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection