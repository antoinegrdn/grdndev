@extends('layouts.app')
@section('title', 'Interventions')

@section('page-title')
    <i class="bi bi-wrench-adjustable me-2 text-primary"></i>Interventions
@endsection

@section('quick-action')
    <a href="{{ route('interventions.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle
    </a>
@endsection

@section('content')
<div class="mf-card">
    {{-- Filters --}}
    <div class="mf-card-header flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap flex-grow-1">
            <div class="mf-search" style="min-width:180px;max-width:280px;">
                <i class="bi bi-search mf-search-icon"></i>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Titre, réf, client..." value="{{ request('search') }}">
            </div>
            <select name="status" class="form-select form-select-sm" style="width:auto">
                <option value="">Statut</option>
                @foreach(['en_attente' => 'En attente','en_cours' => 'En cours','termine' => 'Terminé','annule' => 'Annulé','urgent' => 'Urgent'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="priority" class="form-select form-select-sm" style="width:auto">
                <option value="">Priorité</option>
                @foreach(['basse' => 'Basse','normale' => 'Normale','haute' => 'Haute','critique' => 'Critique'] as $val => $label)
                    <option value="{{ $val }}" {{ request('priority') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @if(auth()->user()->isOwnerOrAdmin() && $technicians->count() > 0)
                <select name="technician_id" class="form-select form-select-sm" style="width:auto">
                    <option value="">Technicien</option>
                    @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}" {{ request('technician_id') == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                    @endforeach
                </select>
            @endif
            <input type="date" name="date_from" class="form-control form-control-sm" style="width:auto" value="{{ request('date_from') }}" title="Du">
            <input type="date" name="date_to" class="form-control form-control-sm" style="width:auto" value="{{ request('date_to') }}" title="Au">
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-funnel"></i></button>
            @if(request()->hasAny(['search','status','priority','technician_id','date_from','date_to']))
                <a href="{{ route('interventions.index') }}" class="btn btn-sm btn-ghost-secondary"><i class="bi bi-x"></i> Réinitialiser</a>
            @endif
        </form>
        <span class="text-muted small">{{ $interventions->total() }}</span>
    </div>

    <div class="table-responsive">
        <table class="mf-table">
            <thead>
                <tr>
                    <th>Réf.</th>
                    <th>Intervention</th>
                    <th>Client</th>
                    <th>Technicien</th>
                    <th>Statut</th>
                    <th>Priorité</th>
                    <th>Date planifiée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($interventions as $i)
                    <tr class="{{ $i->isOverdue() ? 'table-warning' : '' }}">
                        <td><code class="text-muted small">{{ $i->reference ?? '#'.$i->id }}</code></td>
                        <td>
                            <a href="{{ route('interventions.show', $i) }}" class="fw-semibold text-decoration-none text-body">
                                {{ Str::limit($i->title, 40) }}
                            </a>
                            @if($i->isOverdue())
                                <span class="badge bg-danger-subtle text-danger x-small ms-1">Retard</span>
                            @endif
                        </td>
                        <td class="small">{{ $i->client->company_name }}</td>
                        <td>
                            @if($i->technician)
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                         style="width:24px;height:24px;background:{{ $i->technician->color }};font-size:.65rem;flex-shrink:0;">
                                        {{ strtoupper(substr($i->technician->name, 0, 1)) }}
                                    </div>
                                    <span class="small">{{ $i->technician->name }}</span>
                                </div>
                            @else
                                <span class="text-muted small">Non assigné</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <span class="badge-status status-{{ $i->status }} cursor-pointer" data-bs-toggle="dropdown">
                                    {{ $i->status_label }} <i class="bi bi-chevron-down x-small"></i>
                                </span>
                                <ul class="dropdown-menu shadow border-0 p-1">
                                    @foreach(['en_attente' => 'En attente','en_cours' => 'En cours','termine' => 'Terminé','annule' => 'Annulé','urgent' => 'Urgent'] as $val => $label)
                                        @if($val !== $i->status)
                                            <li>
                                                <button class="dropdown-item small rounded" onclick="updateInterventionStatus({{ $i->id }},'{{ $val }}',this)">
                                                    <span class="badge-status status-{{ $val }} me-2">{{ $label }}</span>
                                                </button>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                        <td><span class="badge-status priority-{{ $i->priority }}">{{ $i->priority_label }}</span></td>
                        <td class="small text-muted">{{ $i->scheduled_at ? $i->scheduled_at->format('d/m/Y H:i') : '—' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('interventions.show', $i) }}" class="btn btn-sm btn-ghost-secondary" title="Voir"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('interventions.edit', $i) }}" class="btn btn-sm btn-ghost-secondary" title="Modifier"><i class="bi bi-pencil"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="mf-empty">
                                <i class="bi bi-wrench-adjustable mf-empty-icon"></i>
                                <h5>Aucune intervention</h5>
                                <a href="{{ route('interventions.create') }}" class="btn btn-primary btn-sm mt-2">Créer une intervention</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($interventions->hasPages())
        <div class="p-3 border-top">{{ $interventions->links() }}</div>
    @endif
</div>
@endsection
