@forelse($tasks as $task)
    <div class="border-bottom py-2">
        <strong>{{ $task->title }}</strong>
        <div class="small text-muted">{{ $task->property->name }} - {{ $task->due_at->format('d/m/Y H:i') }} - {{ $task->status }}</div>
    </div>
@empty
    <p class="text-muted mb-0">Aucune tache.</p>
@endforelse
