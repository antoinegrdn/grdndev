@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title')
    <span>Tableau de bord</span>
    <span class="text-muted ms-2 fw-normal small">{{ now()->translatedFormat('l d F Y') }}</span>
@endsection

@section('quick-action')
<a href="{{ route('interventions.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i> Intervention
</a>
@endsection

@section('content')
{{-- KPI Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="mf-stat">
            <div class="mf-stat-icon yellow"><i class="bi bi-clock"></i></div>
            <div>
                <div class="mf-stat-value">{{ $stats['today'] }}</div>
                <div class="mf-stat-label">Aujourd'hui</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="mf-stat">
            <div class="mf-stat-icon blue"><i class="bi bi-arrow-clockwise"></i></div>
            <div>
                <div class="mf-stat-value">{{ $stats['in_progress'] }}</div>
                <div class="mf-stat-label">En cours</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="mf-stat">
            <div class="mf-stat-icon red"><i class="bi bi-exclamation-circle"></i></div>
            <div>
                <div class="mf-stat-value">{{ $stats['overdue'] }}</div>
                <div class="mf-stat-label">En retard</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="mf-stat">
            <div class="mf-stat-icon green"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="mf-stat-value">{{ $stats['done_this_month'] }}</div>
                <div class="mf-stat-label">Ce mois</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="mf-stat">
            <div class="mf-stat-icon purple"><i class="bi bi-people"></i></div>
            <div>
                <div class="mf-stat-value">{{ $stats['total_clients'] }}</div>
                <div class="mf-stat-label">Clients</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="mf-stat">
            <div class="mf-stat-icon orange"><i class="bi bi-file-text"></i></div>
            <div>
                <div class="mf-stat-value">{{ $stats['active_contracts'] }}</div>
                <div class="mf-stat-label">Contrats actifs</div>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="mf-card h-100">
            <div class="mf-card-header">
                <div>
                    <h6 class="fw-bold mb-0">Interventions — 6 derniers mois</h6>
                    <span class="small text-muted">Total vs terminées</span>
                </div>
            </div>
            <div class="mf-card-body">
                <div class="mf-chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mf-card h-100">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0">Répartition statuts</h6>
            </div>
            <div class="mf-card-body">
                <div class="mf-chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Today + Overdue + Upcoming --}}
<div class="row g-3 mb-4">
    {{-- Today --}}
    <div class="col-lg-4">
        <div class="mf-card h-100">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-day me-2 text-primary"></i>Aujourd'hui</h6>
                <span class="badge bg-primary-subtle text-primary">{{ $todayInterventions->count() }}</span>
            </div>
            <div class="mf-card-body p-0">
                @forelse($todayInterventions as $i)
                    <a href="{{ route('interventions.show', $i) }}" class="d-flex align-items-start gap-3 p-3 border-bottom text-decoration-none text-body hover-bg">
                        <div class="flex-shrink-0 mt-1">
                            <span class="badge-status status-{{ $i->status }}">{{ $i->status_label }}</span>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate small">{{ $i->title }}</div>
                            <div class="small text-muted text-truncate">{{ $i->client->company_name }}</div>
                            @if($i->scheduled_at)
                                <div class="x-small text-muted"><i class="bi bi-clock me-1"></i>{{ $i->scheduled_at->format('H:i') }}</div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="mf-empty py-4">
                        <i class="bi bi-calendar-check mf-empty-icon"></i>
                        <p class="small mb-0">Aucune intervention aujourd'hui</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Overdue --}}
    <div class="col-lg-4">
        <div class="mf-card h-100">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle me-2 text-danger"></i>En retard</h6>
                @if($overdueInterventions->count() > 0)
                    <span class="badge bg-danger">{{ $overdueInterventions->count() }}</span>
                @endif
            </div>
            <div class="mf-card-body p-0">
                @forelse($overdueInterventions as $i)
                    <a href="{{ route('interventions.show', $i) }}" class="d-flex align-items-start gap-3 p-3 border-bottom text-decoration-none text-body hover-bg">
                        <div class="flex-shrink-0 mt-1">
                            <span class="badge-status priority-{{ $i->priority }}">{{ $i->priority_label }}</span>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate small">{{ $i->title }}</div>
                            <div class="small text-muted text-truncate">{{ $i->client->company_name }}</div>
                            @if($i->scheduled_at)
                                <div class="x-small text-danger"><i class="bi bi-clock me-1"></i>{{ $i->scheduled_at->diffForHumans() }}</div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="mf-empty py-4">
                        <i class="bi bi-check-all mf-empty-icon text-success"></i>
                        <p class="small mb-0 text-success">Aucun retard !</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Upcoming Reminders --}}
    <div class="col-lg-4">
        <div class="mf-card h-100">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-bell me-2 text-warning"></i>Rappels</h6>
                <a href="{{ route('reminders.index') }}" class="small text-primary text-decoration-none">Voir tout</a>
            </div>
            <div class="mf-card-body p-0">
                @forelse($upcomingReminders as $r)
                    <div class="d-flex align-items-start gap-3 p-3 border-bottom" data-reminder="{{ $r->id }}">
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate small">{{ $r->title }}</div>
                            @if($r->client)
                                <div class="small text-muted">{{ $r->client->company_name }}</div>
                            @endif
                            <div class="x-small text-muted"><i class="bi bi-clock me-1"></i>{{ $r->remind_at->diffForHumans() }}</div>
                        </div>
                        <button class="btn btn-sm btn-ghost-secondary" onclick="dismissReminder({{ $r->id }}, this)">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                @empty
                    <div class="mf-empty py-4">
                        <i class="bi bi-bell-slash mf-empty-icon"></i>
                        <p class="small mb-0">Aucun rappel à venir</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Recent Activity --}}
<div class="mf-card">
    <div class="mf-card-header">
        <h6 class="fw-bold mb-0"><i class="bi bi-activity me-2 text-primary"></i>Activité récente</h6>
        <a href="{{ route('interventions.index') }}" class="btn btn-sm btn-outline-secondary">Voir tout</a>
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
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentInterventions as $i)
                    <tr>
                        <td><code class="text-muted small">{{ $i->reference ?? '#' . $i->id }}</code></td>
                        <td>
                            <a href="{{ route('interventions.show', $i) }}" class="fw-semibold text-decoration-none text-body">
                                {{ Str::limit($i->title, 40) }}
                            </a>
                        </td>
                        <td>{{ $i->client->company_name }}</td>
                        <td>
                            @if($i->technician)
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                         style="width:26px;height:26px;background:{{ $i->technician->color }};font-size:.7rem;">
                                        {{ strtoupper(substr($i->technician->name, 0, 1)) }}
                                    </div>
                                    <span class="small">{{ $i->technician->name }}</span>
                                </div>
                            @else
                                <span class="text-muted small">Non assigné</span>
                            @endif
                        </td>
                        <td><span class="badge-status status-{{ $i->status }}">{{ $i->status_label }}</span></td>
                        <td><span class="badge-status priority-{{ $i->priority }}">{{ $i->priority_label }}</span></td>
                        <td class="text-muted small">
                            {{ $i->scheduled_at ? $i->scheduled_at->format('d/m/Y') : '—' }}
                        </td>
                        <td>
                            <a href="{{ route('interventions.show', $i) }}" class="btn btn-sm btn-ghost-secondary">
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Aucune intervention pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const monthlyData = @json($monthlyStats);
const statusData = @json($statusBreakdown);
document.addEventListener('DOMContentLoaded', function() {
    initMonthlyChart('monthlyChart', monthlyData);
    initStatusChart('statusChart', statusData);
});
</script>
@endpush
