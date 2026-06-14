@extends('layouts.app')
@section('title', 'Taches')
@section('content')
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Taches</h1>
        <p class="text-muted mb-0">Liste triee par bien, puis par echeance.</p>
    </div>
    <a class="btn btn-primary align-self-lg-start" href="{{ route('tasks.create') }}">Ajouter</a>
</div>

<form class="card p-3 mb-3" method="GET" action="{{ route('tasks.index') }}">
    <div class="row g-2 align-items-end">
        <div class="col-md-4 col-lg-3">
            <label class="form-label">Filtrer par date</label>
            <input class="form-control" type="date" name="date" value="{{ request('date') }}">
        </div>
        <div class="col-md-5 col-lg-4">
            <label class="form-label">Filtrer par bien</label>
            <select class="form-select" name="property_id">
                <option value="">Tous les biens</option>
                @foreach($properties as $property)
                    <option value="{{ $property->id }}" @selected($selectedPropertyId === $property->id)>{{ $property->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-auto">
            <button class="btn btn-outline-secondary">Filtrer</button>
            <a class="btn btn-outline-secondary" href="{{ route('tasks.index') }}">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Tache</th><th>Bien</th><th>Echeance</th><th>Statut</th><th>Assignee</th><th></th></tr></thead>
            <tbody>
            @forelse($tasks as $task)
                <tr>
                    <td><strong>{{ $task->title }}</strong><div class="small text-muted">{{ $task->type }}</div></td>
                    <td>{{ $task->property->name }}</td>
                    <td>{{ $task->due_at->format('d/m/Y H:i') }}</td>
                    <td><span class="badge text-bg-{{ $task->status === 'done' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'secondary') }}">{{ $task->status }}</span></td>
                    <td>{{ optional($task->assignee)->name ?: '-' }}</td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('tasks.show', $task) }}">Voir</a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('tasks.edit', $task) }}">Modifier</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Aucune tache.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $tasks->links() }}
</div>
@endsection
