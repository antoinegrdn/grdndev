@extends('layouts.app')
@section('title', $client->company_name)

@section('page-title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('clients.index') }}" class="text-decoration-none">Clients</a></li>
            <li class="breadcrumb-item active">{{ $client->company_name }}</li>
        </ol>
    </nav>
@endsection

@section('quick-action')
    <a href="{{ route('interventions.create', ['client_id' => $client->id]) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Intervention
    </a>
    <a href="{{ route('clients.edit', $client) }}" class="btn btn-outline-secondary btn-sm ms-2">
        <i class="bi bi-pencil me-1"></i>Modifier
    </a>
@endsection

@section('content')
<div class="row g-3">
    {{-- Client Info --}}
    <div class="col-lg-4">
        <div class="mf-card mb-3">
            <div class="mf-card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="mf-stat-icon purple" style="width:52px;height:52px;font-size:1.5rem;border-radius:12px;">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">{{ $client->company_name }}</h5>
                        @if($client->activity_type)
                            <span class="badge bg-secondary-subtle text-secondary small">{{ $client->activity_type }}</span>
                        @endif
                    </div>
                </div>

                <div class="list-group list-group-flush small">
                    @if($client->contact_name)
                        <div class="list-group-item px-0 d-flex gap-2">
                            <i class="bi bi-person text-muted mt-1"></i>
                            <span>{{ $client->contact_name }}</span>
                        </div>
                    @endif
                    @if($client->phone)
                        <div class="list-group-item px-0 d-flex gap-2">
                            <i class="bi bi-telephone text-muted mt-1"></i>
                            <a href="tel:{{ $client->phone }}" class="text-decoration-none text-body">{{ $client->phone }}</a>
                        </div>
                    @endif
                    @if($client->email)
                        <div class="list-group-item px-0 d-flex gap-2">
                            <i class="bi bi-envelope text-muted mt-1"></i>
                            <a href="mailto:{{ $client->email }}" class="text-decoration-none text-body">{{ $client->email }}</a>
                        </div>
                    @endif
                    @if($client->full_address)
                        <div class="list-group-item px-0 d-flex gap-2">
                            <i class="bi bi-geo-alt text-muted mt-1"></i>
                            <span>{{ $client->full_address }}</span>
                        </div>
                    @endif
                    @if($client->notes)
                        <div class="list-group-item px-0 d-flex gap-2">
                            <i class="bi bi-sticky text-muted mt-1"></i>
                            <span class="text-muted">{{ $client->notes }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Equipments --}}
        <div class="mf-card">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-cpu me-2"></i>Équipements ({{ $client->equipments->count() }})</h6>
                <a href="{{ route('equipements.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus"></i></a>
            </div>
            <div class="mf-card-body p-0">
                @forelse($client->equipments as $eq)
                    <a href="{{ route('equipements.show', $eq) }}" class="d-flex align-items-center gap-3 p-3 border-bottom text-decoration-none text-body">
                        <div class="mf-stat-icon {{ $eq->status === 'operational' ? 'green' : 'red' }}" style="width:34px;height:34px;font-size:.9rem;border-radius:8px;">
                            <i class="{{ $eq->type_icon }}"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $eq->name }}</div>
                            <div class="x-small text-muted">{{ $eq->brand }} {{ $eq->model }}</div>
                        </div>
                        @if($eq->isMaintenanceDue())
                            <span class="badge bg-danger-subtle text-danger x-small">Maintenance due</span>
                        @endif
                    </a>
                @empty
                    <div class="p-3 text-center text-muted small">Aucun équipement</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Interventions --}}
    <div class="col-lg-8">
        <div class="mf-card">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-wrench-adjustable me-2"></i>Historique interventions</h6>
                <a href="{{ route('interventions.create', ['client_id' => $client->id]) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Nouvelle
                </a>
            </div>
            <div class="table-responsive">
                <table class="mf-table">
                    <thead>
                        <tr>
                            <th>Réf.</th>
                            <th>Titre</th>
                            <th>Technicien</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($interventions as $i)
                            <tr>
                                <td><code class="text-muted small">{{ $i->reference ?? '#'.$i->id }}</code></td>
                                <td>
                                    <a href="{{ route('interventions.show', $i) }}" class="fw-semibold text-decoration-none text-body small">
                                        {{ Str::limit($i->title, 35) }}
                                    </a>
                                </td>
                                <td class="small">{{ $i->technician?->name ?? '—' }}</td>
                                <td><span class="badge-status status-{{ $i->status }}">{{ $i->status_label }}</span></td>
                                <td class="small text-muted">{{ $i->scheduled_at ? $i->scheduled_at->format('d/m/Y') : '—' }}</td>
                                <td>
                                    <a href="{{ route('interventions.show', $i) }}" class="btn btn-sm btn-ghost-secondary"><i class="bi bi-arrow-right"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-3 small">Aucune intervention</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($interventions->hasPages())
                <div class="p-3 border-top">{{ $interventions->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
