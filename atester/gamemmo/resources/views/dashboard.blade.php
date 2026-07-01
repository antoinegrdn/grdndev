@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')
{{-- Hero --}}
<div class="dashboard-hero mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Bonjour, {{ auth()->user()->name }} 👋</h4>
            <p class="text-muted mb-0">{{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
        </div>
        @if($expiringDocuments->count() > 0)
        <a href="{{ route('documents.index') }}" class="alert alert-warning py-2 px-3 mb-0 d-flex align-items-center gap-2 text-decoration-none" style="border-radius:10px">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span class="small fw-semibold">{{ $expiringDocuments->count() }} doc(s) expirent bientôt</span>
        </a>
        @endif
    </div>
</div>

{{-- Section 1 : Aujourd'hui --}}
<div class="dashboard-section mb-4">
    <div class="dashboard-section-header">
        <h6 class="fw-bold mb-0"><i class="bi bi-sun me-2 text-warning"></i>Aujourd'hui</h6>
        <a href="{{ route('calendar.index') }}" class="btn btn-sm btn-light">Calendrier</a>
    </div>
    @if($todayEvents->isEmpty())
    <div class="dashboard-empty">
        <i class="bi bi-calendar-check fs-2 d-block mb-1 text-muted"></i>
        <span class="text-muted small">Aucun événement aujourd'hui — journée libre !</span>
    </div>
    @else
    <div class="row g-2">
        @foreach($todayEvents as $event)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="today-event-card" style="border-left:4px solid {{ $event->color }}">
                <div class="d-flex align-items-center gap-2">
                    <div class="fw-semibold text-truncate flex-grow-1">{{ $event->title }}</div>
                    <div class="text-muted small flex-shrink-0">
                        @if($event->all_day) Toute la journée
                        @else {{ $event->start_at->format('H:i') }} @endif
                    </div>
                </div>
                @if($event->assignedTo)
                <div class="text-muted small mt-1"><i class="bi bi-person me-1"></i>{{ $event->assignedTo->name }}</div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<div class="row g-4">
    {{-- Section 2 : Prochains rappels --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-bell-fill me-2 text-primary"></i>Prochains rappels</h6>
                <a href="{{ route('reminders.index') }}" class="btn btn-sm btn-light">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @if($overdueReminders->count() > 0)
                @foreach($overdueReminders as $reminder)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom reminder-overdue">
                    <div class="reminder-dot bg-danger"></div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-semibold text-truncate">{{ $reminder->title }}</div>
                        <div class="text-danger small">En retard · {{ $reminder->remind_at->diffForHumans() }}</div>
                    </div>
                    <form action="{{ route('reminders.toggle', $reminder) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-success" title="Fait"><i class="bi bi-check"></i></button>
                    </form>
                </div>
                @endforeach
                @endif
                @forelse($upcomingReminders as $reminder)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="reminder-dot bg-primary"></div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-semibold text-truncate">{{ $reminder->title }}</div>
                        <div class="text-muted small">{{ $reminder->remind_at->isoFormat('ddd D MMM · HH:mm') }}</div>
                    </div>
                </div>
                @empty
                @if($overdueReminders->isEmpty())
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>Aucun rappel à venir
                </div>
                @endif
                @endforelse
            </div>
        </div>
    </div>

    {{-- Section 3 : Tâches --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-check2-square me-2 text-success"></i>Tâches</h6>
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
                                <span class="{{ $task->isOverdue() ? 'text-danger fw-semibold' : '' }}">
                                    <i class="bi bi-calendar-event me-1"></i>{{ $task->due_date->isoFormat('D MMM') }}
                                </span>
                            @endif
                            @if($task->assignedTo) · {{ $task->assignedTo->name }} @endif
                        </div>
                    </div>
                    <span class="badge {{ $task->type==='enfant' ? 'bg-success bg-opacity-10 text-success' : 'bg-primary bg-opacity-10 text-primary' }}">
                        {{ $task->type === 'enfant' ? '📚' : '🏠' }}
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

    {{-- Section 4 : Documents importants --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-folder2-open me-2 text-info"></i>Documents importants</h6>
                <a href="{{ route('documents.index') }}" class="btn btn-sm btn-light">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @if($expiringDocuments->count() > 0)
                <div class="px-3 py-2 bg-warning bg-opacity-10 border-bottom">
                    <div class="small fw-semibold text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Expire bientôt</div>
                    @foreach($expiringDocuments as $doc)
                    <a href="{{ route('documents.show', $doc) }}" class="d-flex align-items-center justify-content-between py-1 text-decoration-none text-dark">
                        <span class="small text-truncate">{{ $doc->title }}</span>
                        <span class="badge bg-warning text-dark ms-2" style="font-size:.7rem">{{ $doc->expiry_date->diffForHumans() }}</span>
                    </a>
                    @endforeach
                </div>
                @endif
                @forelse($recentDocuments as $doc)
                <a href="{{ route('documents.show', $doc) }}" class="d-flex align-items-center gap-3 p-3 border-bottom text-decoration-none text-dark hover-bg">
                    @php
                        $icons = ['pdf'=>'bi-file-earmark-pdf text-danger','image'=>'bi-file-earmark-image text-info','default'=>'bi-file-earmark text-secondary'];
                        $icon = str_contains($doc->file_type ?? '', 'pdf') ? $icons['pdf'] : (str_contains($doc->file_type ?? '', 'image') ? $icons['image'] : $icons['default']);
                    @endphp
                    <i class="bi {{ $icon }} fs-4"></i>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-semibold text-truncate small">{{ $doc->title }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $doc->user->name }} · {{ $doc->created_at->diffForHumans() }}</div>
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

    {{-- Section 5 : Dépenses du mois --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-cash-stack me-2 text-success"></i>Dépenses du mois</h6>
                <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-light">Voir tout</a>
            </div>
            <div class="card-body">
                {{-- Progress budget --}}
                @php
                    $budgetPct = $monthBudgetTotal > 0 ? min(100, round($monthExpenses / $monthBudgetTotal * 100)) : 0;
                    $budgetColor = $budgetPct >= 90 ? 'danger' : ($budgetPct >= 70 ? 'warning' : 'success');
                @endphp
                <div class="d-flex justify-content-between align-items-end mb-2">
                    <div>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($monthExpenses, 2) }} €</div>
                        <div class="text-muted small">dépensés en {{ now()->isoFormat('MMMM') }}</div>
                    </div>
                    @if($monthBudgetTotal > 0)
                    <div class="text-end">
                        <div class="small text-muted">Budget</div>
                        <div class="fw-semibold">{{ number_format($monthBudgetTotal, 2) }} €</div>
                    </div>
                    @endif
                </div>
                @if($monthBudgetTotal > 0)
                <div class="progress mb-2" style="height:8px;border-radius:4px">
                    <div class="progress-bar bg-{{ $budgetColor }}" style="width:{{ $budgetPct }}%"></div>
                </div>
                <div class="small text-muted">{{ $budgetPct }}% du budget utilisé</div>
                @else
                <div class="small text-muted">
                    <a href="{{ route('expenses.index') }}" class="text-decoration-none">Configurer un budget →</a>
                </div>
                @endif

                {{-- Prochains événements (aperçu rapide) --}}
                @if($upcomingEvents->count() > 0)
                <hr class="my-3">
                <div class="small fw-semibold text-muted mb-2"><i class="bi bi-calendar3 me-1"></i>Prochains rendez-vous</div>
                @foreach($upcomingEvents->take(3) as $event)
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge rounded-pill" style="background:{{ $event->color }}20;color:{{ $event->color }};font-size:.7rem">
                        {{ $event->start_at->isoFormat('D MMM') }}
                    </span>
                    <span class="small text-truncate">{{ $event->title }}</span>
                </div>
                @endforeach
                @endif
            </div>
        </div>

        {{-- Points & Récompenses --}}
        @if($pointsLeaderboard->isNotEmpty())
        <div class="card mt-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-trophy me-2 text-warning"></i>Points</h6>
                <div class="d-flex gap-2">
                    @if($pendingRewardClaims > 0)
                    <a href="{{ route('rewards.manage') }}" class="btn btn-sm btn-warning">{{ $pendingRewardClaims }} demande(s)</a>
                    @endif
                    <a href="{{ route('rewards.manage') }}" class="btn btn-sm btn-light">Gérer</a>
                </div>
            </div>
            <div class="card-body p-0">
                @php $maxPts = $pointsLeaderboard->max(fn($m) => $m->pivot->points_total) ?: 1 @endphp
                @foreach($pointsLeaderboard as $i => $member)
                <div class="d-flex align-items-center gap-3 p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="fw-bold text-muted" style="width:20px;text-align:center">
                        {{ $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : $i+1)) }}
                    </div>
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                         style="width:32px;height:32px;flex-shrink:0;background:{{ $member->pivot->color }};font-size:.8rem">
                        {{ strtoupper(substr($member->name,0,1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $member->name }}</div>
                        <div class="progress mt-1" style="height:4px">
                            <div class="progress-bar bg-warning" style="width:{{ round($member->pivot->points_total / $maxPts * 100) }}%"></div>
                        </div>
                    </div>
                    <span class="fw-bold text-warning small">⭐ {{ $member->pivot->points_total }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
