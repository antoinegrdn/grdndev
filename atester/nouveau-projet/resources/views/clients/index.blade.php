@extends('layouts.app')
@section('title', 'Clients')

@section('page-title')
    <i class="bi bi-people me-2 text-primary"></i>Clients
@endsection

@section('quick-action')
    <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouveau client
    </a>
@endsection

@section('content')
<div class="mf-card">
    {{-- Filters --}}
    <div class="mf-card-header flex-wrap gap-2">
        <form method="GET" action="{{ route('clients.index') }}" class="d-flex gap-2 flex-wrap flex-grow-1">
            <div class="mf-search flex-grow-1" style="min-width:200px;max-width:340px;">
                <i class="bi bi-search mf-search-icon"></i>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher un client..." value="{{ request('search') }}">
            </div>
            <select name="status" class="form-select form-select-sm" style="width:auto">
                <option value="">Tous les statuts</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actifs</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactifs</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-funnel"></i></button>
            @if(request()->hasAny(['search','status']))
                <a href="{{ route('clients.index') }}" class="btn btn-sm btn-ghost-secondary"><i class="bi bi-x"></i></a>
            @endif
        </form>
        <span class="text-muted small">{{ $clients->total() }} client(s)</span>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="mf-table">
            <thead>
                <tr>
                    <th>Entreprise</th>
                    <th>Contact</th>
                    <th>Téléphone</th>
                    <th>Ville</th>
                    <th>Interventions</th>
                    <th>Équipements</th>
                    <th>Contrat</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td>
                            <a href="{{ route('clients.show', $client) }}" class="fw-semibold text-decoration-none text-body">
                                {{ $client->company_name }}
                            </a>
                            @if($client->activity_type)
                                <div class="x-small text-muted">{{ $client->activity_type }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="small">{{ $client->contact_name ?: '—' }}</div>
                            @if($client->email)
                                <a href="mailto:{{ $client->email }}" class="x-small text-muted text-decoration-none">{{ $client->email }}</a>
                            @endif
                        </td>
                        <td>
                            @if($client->phone)
                                <a href="tel:{{ $client->phone }}" class="small text-decoration-none text-body">{{ $client->phone }}</a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="small">{{ $client->city ?: '—' }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary">{{ $client->interventions_count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary">{{ $client->equipments_count }}</span>
                        </td>
                        <td>
                            @if($client->contracts->where('status','active')->count())
                                <span class="badge-status status-termine">Actif</span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            @if($client->is_active)
                                <span class="badge-status status-termine">Actif</span>
                            @else
                                <span class="badge-status status-annule">Inactif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-ghost-secondary" title="Voir"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-ghost-secondary" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <a href="{{ route('interventions.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-ghost-secondary text-primary" title="Nouvelle intervention"><i class="bi bi-plus-circle"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <div class="mf-empty">
                                <i class="bi bi-people mf-empty-icon"></i>
                                <h5>Aucun client trouvé</h5>
                                <p class="small">Commencez par créer votre premier client.</p>
                                <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i>Créer un client
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($clients->hasPages())
        <div class="p-3 border-top">{{ $clients->links() }}</div>
    @endif
</div>
@endsection
