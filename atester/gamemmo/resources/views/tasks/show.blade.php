@extends('layouts.app')
@section('title', $task->title)

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('tasks.index', ['type'=>$task->type]) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <h4 class="fw-bold mb-0">{{ $task->title }}</h4>
        <div class="text-muted small">
            Créée par {{ $task->creator->name }} · {{ $task->created_at->diffForHumans() }}
        </div>
    </div>
    <div class="d-flex gap-2">
        {{-- Toggle statut --}}
        <form action="{{ route('tasks.toggle', $task) }}" method="POST">
            @csrf @method('PATCH')
            @php
                $statusConfig = [
                    'pending'     => ['label'=>'À faire',  'class'=>'btn-outline-secondary'],
                    'in_progress' => ['label'=>'En cours', 'class'=>'btn-outline-warning'],
                    'done'        => ['label'=>'✅ Terminé','class'=>'btn-success'],
                ];
            @endphp
            <button class="btn {{ $statusConfig[$task->status]['class'] }}">
                {{ $statusConfig[$task->status]['label'] }} →
            </button>
        </form>
        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
    </div>
</div>

<div class="row g-4">
    {{-- Colonne principale --}}
    <div class="col-md-8">

        {{-- Infos --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-4">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Type</div>
                        <span class="badge {{ $task->type==='enfant' ? 'bg-success' : 'bg-primary' }} bg-opacity-15 {{ $task->type==='enfant' ? 'text-success' : 'text-primary' }}">
                            {{ $task->type === 'enfant' ? '📚 Devoir' : '🏠 Tâche' }}
                        </span>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Priorité</div>
                        <span class="badge {{ ['high'=>'bg-danger','medium'=>'bg-warning text-dark','low'=>'bg-success'][$task->priority] }} bg-opacity-15">
                            {{ ['high'=>'🔴 Urgent','medium'=>'🟡 Normal','low'=>'🟢 Faible'][$task->priority] }}
                        </span>
                    </div>
                    @if($task->assignedTo)
                    <div class="col-sm-4">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Assigné à</div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                                 style="width:28px;height:28px;background:{{ $task->assignedTo->households->first()?->pivot->color ?? '#4f46e5' }};font-size:.75rem">
                                {{ strtoupper(substr($task->assignedTo->name,0,1)) }}
                            </div>
                            {{ $task->assignedTo->name }}
                        </div>
                    </div>
                    @endif
                    @if($task->due_date)
                    <div class="col-sm-4">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Échéance</div>
                        <span class="{{ $task->isOverdue() ? 'text-danger fw-semibold' : '' }}">
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ $task->due_date->isoFormat('dddd D MMMM') }}
                            @if($task->due_time)
                                <span class="badge bg-primary bg-opacity-10 text-primary ms-1">
                                    <i class="bi bi-clock me-1"></i>{{ substr($task->due_time, 0, 5) }}
                                </span>
                            @endif
                            @if($task->isOverdue()) <span class="badge bg-danger ms-1">En retard</span> @endif
                        </span>
                    </div>
                    @endif
                    @if($task->subject)
                    <div class="col-sm-4">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Matière</div>
                        {{ $task->subject }}
                    </div>
                    @endif
                    @if($task->points > 0)
                    <div class="col-sm-4">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Points</div>
                        <span class="badge bg-warning text-dark fw-bold">⭐ {{ $task->points }} pts</span>
                    </div>
                    @endif
                    @if($task->is_daily)
                    <div class="col-sm-4">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Checklist</div>
                        <span class="badge bg-info bg-opacity-10 text-info">🔄 Quotidienne</span>
                    </div>
                    @endif
                    @if($task->is_recurring)
                    <div class="col-sm-4">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Récurrence</div>
                        <span class="badge" style="background:#ede9fe;color:#5b21b6">
                            🔁 {{ $task->recurringLabel() }}
                        </span>
                    </div>
                    @endif
                    @if($task->description)
                    <div class="col-12">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Description</div>
                        <p class="mb-0">{{ $task->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sous-tâches --}}
        <div class="card mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-list-check me-2"></i>Sous-tâches</h6>
                @php $progress = $task->subtasksProgress() @endphp
                @if($task->subtasks->count() > 0)
                <span class="text-muted small">{{ $progress['done'] }}/{{ $progress['total'] }} — {{ $progress['percent'] }}%</span>
                @endif
            </div>
            <div class="card-body">
                @if($task->subtasks->count() > 0)
                <div class="progress mb-3" style="height:6px">
                    <div class="progress-bar bg-success" style="width:{{ $progress['percent'] }}%"></div>
                </div>
                @foreach($task->subtasks as $subtask)
                <div class="d-flex align-items-center gap-2 mb-2">
                    <form action="{{ route('tasks.subtasks.toggle', [$task, $subtask]) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm p-0 border-0 bg-transparent">
                            <i class="bi bi-{{ $subtask->is_done ? 'check-circle-fill text-success' : 'circle text-muted' }} fs-5"></i>
                        </button>
                    </form>
                    <span class="flex-grow-1 @if($subtask->is_done) text-decoration-line-through text-muted @endif">
                        {{ $subtask->title }}
                    </span>
                    <form action="{{ route('tasks.subtasks.destroy', [$task, $subtask]) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-x"></i></button>
                    </form>
                </div>
                @endforeach
                @endif

                <form action="{{ route('tasks.subtasks.store', $task) }}" method="POST" class="mt-2">
                    @csrf
                    <div class="input-group input-group-sm">
                        <input type="text" name="title" class="form-control" placeholder="Ajouter une sous-tâche..." required>
                        <button class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i></button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Commentaires --}}
        <div class="card">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0">
                    <i class="bi bi-chat-dots me-2"></i>Commentaires ({{ $task->comments->count() }})
                </h6>
            </div>
            <div class="card-body">
                @forelse($task->comments as $comment)
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                         style="width:34px;height:34px;background:#4f46e5;font-size:.8rem">
                        {{ strtoupper(substr($comment->user->name,0,1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold small">{{ $comment->user->name }}</span>
                            <span class="text-muted small">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="bg-light rounded p-2 mt-1">{{ $comment->content }}</div>
                        @if($comment->user_id === auth()->id())
                        <form action="{{ route('tasks.comments.destroy', [$task, $comment]) }}" method="POST" class="mt-1">
                            @csrf @method('DELETE')
                            <button class="btn btn-link btn-sm text-danger p-0" style="font-size:.75rem">
                                <i class="bi bi-trash me-1"></i>Supprimer
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-muted small text-center py-2">Aucun commentaire</div>
                @endforelse

                <form action="{{ route('tasks.comments.store', $task) }}" method="POST" class="mt-3">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="content" class="form-control" placeholder="Ajouter un commentaire..." required maxlength="1000">
                        <button class="btn btn-primary"><i class="bi bi-send"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-md-4">
        {{-- Modifier --}}
        <div class="card">
            <div class="card-header py-3"><h6 class="fw-semibold mb-0"><i class="bi bi-pencil me-2"></i>Modifier</h6></div>
            <div class="card-body">
                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf @method('PUT')
                    @include('tasks._form', ['task'=>$task,'members'=>$members,'taskType'=>$task->type])
                    <div class="mt-3">
                        <button class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
