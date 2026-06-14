@extends('layouts.app')
@section('title', 'Équipements')

@section('page-title')
    <i class="bi bi-cpu me-2 text-primary"></i>Équipements
@endsection

@section('quick-action')
    <a href="{{ route('equipements.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvel équipement
    </a>
@endsection

@section('content')
<div class="mf-card">
    <div class="mf-card-header flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap flex-grow-1">
            <div class="mf-search" style="min-width:180px;max-width:280px;">
                <i class="bi bi-search mf-search-icon"></i>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Nom, série, marque..." value="{{ request('search') }}">
            </div>
            <select name="type" class="form-select form-select-sm" style="width:auto">
                <option value="">Type</option>
                @foreach(['pompe'=>'Pompe','climatisation'=>'Climatisation','chaudiere'=>'Chaudière','filtre_piscine'=>'Filtre piscine','electrique'=>'Électrique','autre'=>'Autre'] as $val=>$label)
                    <option value="{{ $val }}" {{ request('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select-sm" style="width:auto">
                <option value="">Statut</option>
                @foreach(['operational'=>'Opérationnel','maintenance'=>'En maintenance','defective'=>'Défaillant','retired'=>'Retiré'] as $val=>$label)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="maintenance" class="form-select form-select-sm" style="width:auto">
                <option value="">Maintenance</option>
                <option value="due" {{ request('maintenance') === 'due' ? 'selected' : '' }}>À planifier</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-funnel"></i></button>
            @if(request()->hasAny(['search','type','status','maintenance']))
                <a href="{{ route('equipements.index') }}" class="btn btn-sm btn-ghost-secondary"><i class="bi bi-x"></i></a>
            @endif
        </form>
        <span class="text-muted small">{{ $equipments->total() }}</span>
    </div>

    <div class="table-responsive">
        <table class="mf-table">
            <thead>
                <tr>
                    <th>Équipement</th>
                    <th>Client</th>
                    <th>Type</th>
                    <th>N° Série</th>
                    <th>Garantie</th>
                    <th>Prochaine maintenance</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipments as $eq)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="mf-stat-icon {{ $eq->status === 'operational' ? 'green' : ($eq->status === 'defective' ? 'red' : 'yellow') }}"
                                     style="width:32px;height:32px;font-size:.85rem;border-radius:8px;">
                                    <i class="{{ $eq->type_icon }}"></i>
                                </div>
                                <div>
                                    <a href="{{ route('equipements.show', $eq) }}" class="fw-semibold text-decoration-none text-body small">{{ $eq->name }}</a>
                                    @if($eq->brand)
                                        <div class="x-small text-muted">{{ $eq->brand }} {{ $eq->model }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('clients.show', $eq->client) }}" class="small text-decoration-none text-body">{{ $eq->client->company_name }}</a>
                        </td>
                        <td><span class="small text-muted">{{ $eq->type_label }}</span></td>
                        <td><code class="x-small text-muted">{{ $eq->serial_number ?: '—' }}</code></td>
                        <td class="small">
                            @if($eq->warranty_expires)
                                <span class="{{ $eq->isUnderWarranty() ? 'text-success' : 'text-danger' }}">
                                    {{ $eq->warranty_expires->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="small">
                            @if($eq->next_maintenance)
                                <span class="{{ $eq->isMaintenanceDue() ? 'text-danger fw-semibold' : 'text-body' }}">
                                    @if($eq->isMaintenanceDue())<i class="bi bi-exclamation-circle me-1"></i>@endif
                                    {{ $eq->next_maintenance->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $colors = ['operational'=>'status-termine','maintenance'=>'status-en_cours','defective'=>'status-urgent','retired'=>'status-annule'];
                                $labels = ['operational'=>'Opérationnel','maintenance'=>'Maintenance','defective'=>'Défaillant','retired'=>'Retiré'];
                            @endphp
                            <span class="badge-status {{ $colors[$eq->status] ?? '' }}">{{ $labels[$eq->status] ?? $eq->status }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('equipements.show', $eq) }}" class="btn btn-sm btn-ghost-secondary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('equipements.edit', $eq) }}" class="btn btn-sm btn-ghost-secondary"><i class="bi bi-pencil"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="mf-empty">
                                <i class="bi bi-cpu mf-empty-icon"></i>
                                <h5>Aucun équipement</h5>
                                <a href="{{ route('equipements.create') }}" class="btn btn-primary btn-sm mt-2">Ajouter un équipement</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($equipments->hasPages())
        <div class="p-3 border-top">{{ $equipments->links() }}</div>
    @endif
</div>
@endsection
