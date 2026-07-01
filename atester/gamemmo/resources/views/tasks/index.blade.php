@extends('layouts.app')
@section('title', 'Tâches & Devoirs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-check2-square me-2"></i>Tâches & Devoirs</h4>
        <p class="text-muted mb-0">Organisez les tâches de toute la famille</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tasks.export', ['type' => $type]) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-download me-1"></i>CSV
        </a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
            <i class="bi bi-plus-lg me-1"></i>Ajouter
        </button>
    </div>
</div>

{{-- Onglets adulte / enfant --}}
<div class="d-flex flex-wrap align-items-center gap-3 mb-4">
    <ul class="nav nav-pills mb-0">
        <li class="nav-item">
            <a class="nav-link @if($type==='adulte') active @endif"
               href="{{ route('tasks.index', array_merge(request()->only('member'), ['type'=>'adulte'])) }}">
                🏠 Tâches communes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link @if($type==='enfant') active @endif"
               href="{{ route('tasks.index', array_merge(request()->only('member'), ['type'=>'enfant'])) }}">
                📚 Devoirs enfants
            </a>
        </li>
    </ul>

    {{-- Filtre par membre --}}
    <div class="d-flex gap-2 ms-auto flex-wrap">
        <a href="{{ route('tasks.index', ['type'=>$type]) }}"
           class="btn btn-sm @if(!$selectedMember) btn-primary @else btn-light @endif">Tous</a>
        @foreach($members as $member)
        <a href="{{ route('tasks.index', ['type'=>$type, 'member'=>$member->id]) }}"
           class="btn btn-sm @if($selectedMember?->id === $member->id) btn-primary @else btn-light @endif"
           style="border-left:3px solid {{ $member->pivot->color }}">
            {{ $member->name }}
            @if($type==='enfant')
                <span class="badge ms-1" style="background:{{ $member->pivot->color }}20;color:{{ $member->pivot->color }}">
                    {{ $member->pivot->points_total }} pts
                </span>
            @endif
        </a>
        @endforeach
    </div>
</div>

@php
$byStatus = $tasks->groupBy('status');
$statuses = [
    'pending'     => ['label'=>'À faire',   'color'=>'#6b7280', 'icon'=>'bi-circle'],
    'in_progress' => ['label'=>'En cours',  'color'=>'#f59e0b', 'icon'=>'bi-arrow-right-circle-fill'],
    'done'        => ['label'=>'Terminé',   'color'=>'#10b981', 'icon'=>'bi-check-circle-fill'],
];
@endphp

<div class="row g-4">
    @foreach($statuses as $statusKey => $statusInfo)
    <div class="col-12 col-md-4">
        <div class="card h-100">
            <div class="card-header py-3 d-flex align-items-center gap-2"
                 style="border-left:4px solid {{ $statusInfo['color'] }}">
                <i class="bi {{ $statusInfo['icon'] }}" style="color:{{ $statusInfo['color'] }}"></i>
                <h6 class="fw-semibold mb-0">{{ $statusInfo['label'] }}</h6>
                <span class="badge rounded-pill ms-auto"
                      style="background:{{ $statusInfo['color'] }}20;color:{{ $statusInfo['color'] }}">
                    {{ $byStatus->get($statusKey, collect())->count() }}
                </span>
            </div>
            <div class="card-body p-2">
                @forelse($byStatus->get($statusKey, collect()) as $task)
                <div class="card mb-2 border-0 bg-light priority-{{ $task->priority }}">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start gap-2">
                            {{-- Toggle statut --}}
                            <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="mt-1" style="flex-shrink:0">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm p-0 border-0 bg-transparent"
                                        style="color:{{ $statusInfo['color'] }}" title="Changer statut">
                                    <i class="bi {{ $statusInfo['icon'] }} fs-5"></i>
                                </button>
                            </form>

                            <div class="flex-grow-1 overflow-hidden">
                                {{-- Titre --}}
                                <a href="{{ route('tasks.show', $task) }}"
                                   class="fw-semibold text-decoration-none text-dark @if($task->isDone()) text-decoration-line-through text-muted @endif d-block text-truncate">
                                    {{ $task->title }}
                                </a>

                                {{-- Badges --}}
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    @if($task->is_daily)
                                        <span class="badge bg-info bg-opacity-10 text-info" style="font-size:.7rem">🔄 Quotidien</span>
                                    @endif
                                    @if($task->is_recurring)
                                        <span class="badge" style="font-size:.7rem;background:#ede9fe;color:#5b21b6">
                                            🔁 {{ $task->recurringLabel() }}
                                        </span>
                                    @endif
                                    @if($task->subject)
                                        <span class="badge bg-info bg-opacity-10 text-info" style="font-size:.7rem">{{ $task->subject }}</span>
                                    @endif
                                    @if($task->due_date)
                                        <span class="badge {{ $task->isOverdue() ? 'bg-danger' : 'bg-secondary bg-opacity-10 text-secondary' }}" style="font-size:.7rem">
                                            <i class="bi bi-calendar-event me-1"></i>{{ $task->due_date->isoFormat('D MMM') }}{{ $task->due_time ? ' à ' . substr($task->due_time, 0, 5) : '' }}
                                        </span>
                                    @endif
                                    @if($task->assignedTo)
                                        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:.7rem">
                                            <i class="bi bi-person me-1"></i>{{ $task->assignedTo->name }}
                                        </span>
                                    @endif
                                    @if($task->points > 0)
                                        <span class="badge bg-warning text-dark" style="font-size:.7rem">
                                            ⭐ {{ $task->points }} pts
                                        </span>
                                    @endif
                                </div>

                                {{-- Sous-tâches progress --}}
                                @if($task->subtasks->count() > 0)
                                @php $progress = $task->subtasksProgress() @endphp
                                <div class="mt-2">
                                    <div class="d-flex justify-content-between" style="font-size:.72rem;color:#6b7280">
                                        <span>{{ $progress['done'] }}/{{ $progress['total'] }} sous-tâches</span>
                                        <span>{{ $progress['percent'] }}%</span>
                                    </div>
                                    <div class="progress mt-1" style="height:4px">
                                        <div class="progress-bar bg-success" style="width:{{ $progress['percent'] }}%"></div>
                                    </div>
                                </div>
                                @endif

                                {{-- Commentaires --}}
                                @if($task->comments->count() > 0)
                                <div class="mt-1" style="font-size:.75rem;color:#6b7280">
                                    <i class="bi bi-chat-dots me-1"></i>{{ $task->comments->count() }} commentaire(s)
                                </div>
                                @endif
                            </div>

                            {{-- Bouton "Prendre" si pas assigné --}}
                            @if(! $task->assigned_to && $task->status !== 'done')
                            <form action="{{ route('tasks.claim', $task) }}" method="POST" style="flex-shrink:0">
                                @csrf
                                <button class="btn btn-sm btn-outline-success py-0 px-2"
                                        title="Prendre cette tâche" style="font-size:.75rem">
                                    <i class="bi bi-hand-index-thumb me-1"></i>Prendre
                                </button>
                            </form>
                            @endif

                            {{-- Menu --}}
                            <div class="dropdown" style="flex-shrink:0">
                                <button class="btn btn-sm btn-light border-0 p-1" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item small" href="{{ route('tasks.show', $task) }}">
                                        <i class="bi bi-eye me-2"></i>Détail / Commentaires
                                    </a></li>
                                    <li><button class="dropdown-item small" data-bs-toggle="modal"
                                                data-bs-target="#editTask{{ $task->id }}">
                                        <i class="bi bi-pencil me-2"></i>Modifier
                                    </button></li>
                                    <li><form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                              onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button class="dropdown-item text-danger small">
                                            <i class="bi bi-trash me-2"></i>Supprimer
                                        </button>
                                    </form></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal édition --}}
                <div class="modal fade" id="editTask{{ $task->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header py-2">
                                <h6 class="modal-title">Modifier la tâche</h6>
                                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('tasks.update', $task) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-body">
                                    @include('tasks._form', ['task'=>$task,'members'=>$members,'taskType'=>$type])
                                </div>
                                <div class="modal-footer py-2">
                                    <button class="btn btn-primary btn-sm">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4 small">
                    <i class="bi bi-inbox fs-3 d-block mb-1 opacity-50"></i>Aucune tâche
                </div>
                @endforelse
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Modal Ajouter --}}
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Nouvelle tâche</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @include('tasks._form', ['task'=>null,'members'=>$members,'taskType'=>$type])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
