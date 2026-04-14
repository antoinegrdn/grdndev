@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Bonjour, {{ auth()->user()->name }} 👋</h4>
        <p class="text-muted mb-0">{{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card bg-primary bg-opacity-10 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#4f46e5;color:#fff"><i class="bi bi-calendar3"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ $upcomingEvents->count() }}</div>
                    <div class="text-muted small">Prochains RDV</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card bg-warning bg-opacity-10 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#f59e0b;color:#fff"><i class="bi bi-check2-square"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ $pendingTasks->count() }}</div>
                    <div class="text-muted small">Tâches en cours</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card bg-success bg-opacity-10 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#10b981;color:#fff"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ number_format($monthExpenses, 2) }}€</div>
                    <div class="text-muted small">Dépenses ce mois</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card bg-danger bg-opacity-10 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#ef4444;color:#fff"><i class="bi bi-bell"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ $overdueReminders->count() }}</div>
                    <div class="text-muted small">Rappels en retard</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Alertes documents expirés --}}
@if($expiringDocuments->count() > 0)
<div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
    <div>
        <strong>{{ $expiringDocuments->count() }} document(s)</strong> expirent dans moins de 30 jours :
        {{ $expiringDocuments->pluck('title')->join(', ') }}
    </div>
</div>
@endif

<div class="row g-4">
    {{-- Prochains événements --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-calendar3 me-2 text-primary"></i>Prochains événements</h6>
                <a href="{{ route('calendar.index') }}" class="btn btn-sm btn-light">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @forelse($upcomingEvents as $event)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="rounded-3 text-center p-2" style="background:{{ $event->color }}20;min-width:48px">
                        <div class="fw-bold" style="color:{{ $event->color }};line-height:1">{{ $event->start_at->format('d') }}</div>
                        <div class="small" style="color:{{ $event->color }}">{{ $event->start_at->isoFormat('MMM') }}</div>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-semibold text-truncate">{{ $event->title }}</div>
                        <div class="text-muted small">
                            @if($event->all_day) Toute la journée
                            @else {{ $event->start_at->format('H:i') }} @endif
                            @if($event->assignedTo) · {{ $event->assignedTo->name }} @endif
                        </div>
                    </div>
                    @php $catLabels = ['rdv_medical'=>'🏥 Médical','ecole'=>'📚 École','sport'=>'⚽ Sport','sortie'=>'🎉 Sortie','ct_auto'=>'🚗 CT Auto','ct_moto'=>'🏍️ CT Moto','rdv_garage'=>'🔧 Garage','anniversaire'=>'🎂 Anniversaire','vacances'=>'🏖️ Vacances','travail'=>'💼 Travail','maison'=>'🏠 Maison','autre'=>'📅 Autre']; @endphp
                    <span class="badge rounded-pill" style="background:{{ $event->color }}20;color:{{ $event->color }}">
                        {{ $catLabels[$event->category] ?? $event->category }}
                    </span>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>Aucun événement à venir
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Tâches en attente --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-check2-square me-2 text-warning"></i>Tâches en attente</h6>
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-light">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @forelse($pendingTasks as $task)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom priority-{{ $task->priority }}">
                    <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-secondary rounded-circle p-0" style="width:28px;height:28px">
                            <i class="bi bi-{{ $task->status === 'in_progress' ? 'arrow-right' : 'circle' }}"></i>
                        </button>
                    </form>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-semibold text-truncate">{{ $task->title }}</div>
                        <div class="text-muted small">
                            @if($task->due_date)
                                <i class="bi bi-calendar-event me-1"></i>
                                <span class="{{ $task->isOverdue() ? 'text-danger fw-semibold' : '' }}">
                                    {{ $task->due_date->isoFormat('D MMM') }}{{ $task->due_time ? ' · ' . substr($task->due_time, 0, 5) : '' }}
                                </span>
                            @endif
                            @if($task->assignedTo) · {{ $task->assignedTo->name }} @endif
                        </div>
                    </div>
                    <span class="badge @if($task->type==='enfant') bg-success @else bg-primary @endif bg-opacity-10 @if($task->type==='enfant') text-success @else text-primary @endif">
                        {{ $task->type === 'enfant' ? '📚 Devoir' : '🏠 Tâche' }}
                    </span>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-check-all fs-2 d-block mb-2"></i>Toutes les tâches sont faites !
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Derniers documents --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-folder2-open me-2 text-info"></i>Derniers documents</h6>
                <a href="{{ route('documents.index') }}" class="btn btn-sm btn-light">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentDocuments as $doc)
                <a href="{{ route('documents.show', $doc) }}" class="d-flex align-items-center gap-3 p-3 border-bottom text-decoration-none text-dark hover-bg">
                    <div class="rounded-3 p-2 text-center" style="width:40px">
                        @php
                            $icons = ['pdf'=>'bi-file-earmark-pdf text-danger','image'=>'bi-file-earmark-image text-info','default'=>'bi-file-earmark text-secondary'];
                            $icon = str_contains($doc->file_type ?? '', 'pdf') ? $icons['pdf'] : (str_contains($doc->file_type ?? '', 'image') ? $icons['image'] : $icons['default']);
                        @endphp
                        <i class="bi {{ $icon }} fs-4"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-semibold text-truncate">{{ $doc->title }}</div>
                        <div class="text-muted small">{{ $doc->user->name }} · {{ $doc->created_at->diffForHumans() }}</div>
                    </div>
                    <span class="badge badge-{{ $doc->category }}">{{ ucfirst($doc->category) }}</span>
                </a>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-folder-x fs-2 d-block mb-2"></i>Aucun document
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Classement points --}}
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-trophy me-2 text-warning"></i>Points & Récompenses</h6>
                <div class="d-flex gap-2">
                    @if($pendingRewardClaims > 0)
                    <a href="{{ route('rewards.manage') }}" class="btn btn-sm btn-warning">
                        {{ $pendingRewardClaims }} demande(s)
                    </a>
                    @endif
                    <a href="{{ route('rewards.manage') }}" class="btn btn-sm btn-light">Gérer</a>
                </div>
            </div>
            <div class="card-body p-0">
                @foreach($pointsLeaderboard as $i => $member)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="fw-bold text-muted" style="width:20px;text-align:center">
                        {{ $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : $i+1)) }}
                    </div>
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                         style="width:34px;height:34px;flex-shrink:0;background:{{ $member->pivot->color }};font-size:.85rem">
                        {{ strtoupper(substr($member->name,0,1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $member->name }}</div>
                        <div class="progress mt-1" style="height:4px">
                            @php $maxPts = $pointsLeaderboard->max(fn($m) => $m->pivot->points_total) ?: 1 @endphp
                            <div class="progress-bar bg-warning"
                                 style="width:{{ round($member->pivot->points_total / $maxPts * 100) }}%"></div>
                        </div>
                    </div>
                    <span class="fw-bold text-warning">⭐ {{ $member->pivot->points_total }}</span>
                </div>
                @endforeach
                @if($pointsLeaderboard->isEmpty())
                <div class="p-4 text-center text-muted small">Aucun point gagné pour le moment</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Rappels en retard --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-bell me-2 text-danger"></i>Rappels</h6>
                <a href="{{ route('reminders.index') }}" class="btn btn-sm btn-light">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @forelse($overdueReminders as $reminder)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="stat-icon" style="width:36px;height:36px;border-radius:8px;background:#fee2e2;color:#ef4444;font-size:1rem">
                        <i class="bi bi-alarm"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $reminder->title }}</div>
                        <div class="text-danger small">{{ $reminder->remind_at->diffForHumans() }}</div>
                    </div>
                    <form action="{{ route('reminders.toggle', $reminder) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-success" title="Marquer fait"><i class="bi bi-check"></i></button>
                    </form>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>Aucun rappel en retard
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
