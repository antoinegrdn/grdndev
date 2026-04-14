<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskSubtask;
use App\Models\TaskComment;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private function household()
    {
        return auth()->user()->currentHousehold();
    }

    public function index(Request $request)
    {
        $household = $this->household();
        $members   = $household->members;

        $type      = $request->input('type', 'adulte');
        $memberId  = $request->input('member');

        $query = $household->tasks()
            ->where('type', $type)
            ->with(['assignedTo', 'creator', 'subtasks', 'comments'])
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'in_progress' THEN 1 WHEN 'done' THEN 2 ELSE 3 END")
            ->orderBy('due_date');

        if ($memberId) {
            $query->where('assigned_to', $memberId);
        }

        // Réinitialiser les checklists journalières non faites aujourd'hui
        if ($type === 'enfant') {
            $household->tasks()
                ->where('is_daily', true)
                ->where('status', 'done')
                ->where(fn($q) => $q->whereNull('daily_completed_at')->orWhereDate('daily_completed_at', '<', today()))
                ->update(['status' => 'pending', 'daily_completed_at' => null]);
        }

        $tasks = $query->get();

        $selectedMember = $memberId ? $members->find($memberId) : null;

        return view('tasks.index', compact('tasks', 'household', 'members', 'type', 'selectedMember'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'                => 'required|string|max:255',
            'description'          => 'nullable|string',
            'type'                 => 'required|in:adulte,enfant',
            'priority'             => 'required|in:low,medium,high',
            'subject'              => 'nullable|string|max:100',
            'due_date'             => 'nullable|date',
            'due_time'             => 'nullable|date_format:H:i',
            'assigned_to'          => 'nullable|exists:users,id',
            'points'               => 'nullable|integer|min:0|max:1000',
            'is_daily'             => 'boolean',
            'is_recurring'         => 'boolean',
            'recurring_frequency'  => 'nullable|in:daily,weekly,monthly',
            'recurring_interval'   => 'nullable|integer|min:1|max:365',
            'recurring_days'       => 'nullable|array',
            'subtasks'             => 'nullable|array',
            'subtasks.*'           => 'string|max:255',
        ]);

        $data['household_id']        = $this->household()->id;
        $data['user_id']             = auth()->id();
        $data['status']              = 'pending';
        $data['points']              = $data['points'] ?? 0;
        $data['is_daily']            = $request->boolean('is_daily');
        $data['is_recurring']        = $request->boolean('is_recurring');
        $data['recurring_interval']  = $data['recurring_interval'] ?? 1;

        $subtasksData = $data['subtasks'] ?? [];
        unset($data['subtasks']);

        $task = Task::create($data);

        // Sous-tâches
        foreach (array_filter($subtasksData) as $i => $title) {
            TaskSubtask::create(['task_id' => $task->id, 'title' => $title, 'order' => $i]);
        }

        return back()->with('success', 'Tâche ajoutée !');
    }

    public function show(Task $task)
    {
        abort_if($task->household_id !== $this->household()->id, 403);
        $task->load(['subtasks', 'comments.user', 'assignedTo', 'creator']);
        $members = $this->household()->members;

        return view('tasks.show', compact('task', 'members'));
    }

    public function toggleStatus(Task $task)
    {
        abort_if($task->household_id !== $this->household()->id, 403);

        $next = ['pending' => 'in_progress', 'in_progress' => 'done', 'done' => 'pending'];
        $newStatus = $next[$task->status];

        $updateData = ['status' => $newStatus];

        // Si on marque "done"
        if ($newStatus === 'done') {
            if ($task->is_daily) {
                $updateData['daily_completed_at'] = today();
            }

            // Si pas encore assigné → auto-assigner à l'utilisateur courant
            if (! $task->assigned_to) {
                $updateData['assigned_to'] = auth()->id();
                $task->assigned_to = auth()->id();
            }

            // Ajouter les points au membre qui complète
            if ($task->points > 0) {
                $this->addPoints($this->household(), $task->assigned_to, $task->points);
            }

            // Si récurrente : créer la prochaine occurrence
            if ($task->is_recurring && $task->recurring_frequency) {
                $this->createNextRecurrence($task);
            }
        }

        // Si on "dé-marque" done → retirer les points
        if ($task->status === 'done' && $newStatus !== 'done') {
            if ($task->points > 0 && $task->assigned_to) {
                $this->subtractPoints($this->household(), $task->assigned_to, $task->points);
            }
        }

        $task->update($updateData);

        return back();
    }

    public function claim(Task $task)
    {
        abort_if($task->household_id !== $this->household()->id, 403);
        abort_if($task->status === 'done', 403);

        $task->update([
            'assigned_to' => auth()->id(),
            'status'      => 'in_progress',
        ]);

        return back()->with('success', 'Tâche prise en charge !');
    }

    private function addPoints($household, int $userId, int $points): void
    {
        $member = $household->members()->where('users.id', $userId)->first();
        if (! $member) return;

        $household->members()->updateExistingPivot($userId, [
            'points_total' => $member->pivot->points_total + $points,
        ]);
    }

    private function subtractPoints($household, int $userId, int $points): void
    {
        $member = $household->members()->where('users.id', $userId)->first();
        if (! $member) return;

        $household->members()->updateExistingPivot($userId, [
            'points_total' => max(0, $member->pivot->points_total - $points),
        ]);
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'title'                => 'required|string|max:255',
            'description'          => 'nullable|string',
            'priority'             => 'required|in:low,medium,high',
            'subject'              => 'nullable|string|max:100',
            'due_date'             => 'nullable|date',
            'due_time'             => 'nullable|date_format:H:i',
            'assigned_to'          => 'nullable|exists:users,id',
            'status'               => 'required|in:pending,in_progress,done',
            'points'               => 'nullable|integer|min:0|max:1000',
            'is_daily'             => 'boolean',
            'is_recurring'         => 'boolean',
            'recurring_frequency'  => 'nullable|in:daily,weekly,monthly',
            'recurring_interval'   => 'nullable|integer|min:1|max:365',
        ]);

        $data['is_daily']           = $request->boolean('is_daily');
        $data['is_recurring']       = $request->boolean('is_recurring');
        $data['recurring_interval'] = $data['recurring_interval'] ?? 1;

        $task->update($data);

        return back()->with('success', 'Tâche mise à jour.');
    }

    public function destroy(Task $task)
    {
        abort_if($task->household_id !== $this->household()->id, 403);
        $task->subtasks()->delete();
        $task->comments()->delete();
        $task->delete();

        return back()->with('success', 'Tâche supprimée.');
    }

    // Sous-tâches
    public function storeSubtask(Request $request, Task $task)
    {
        abort_if($task->household_id !== $this->household()->id, 403);

        $data = $request->validate(['title' => 'required|string|max:255']);

        $order = $task->subtasks()->max('order') + 1;
        TaskSubtask::create(['task_id' => $task->id, 'title' => $data['title'], 'order' => $order]);

        return back();
    }

    public function toggleSubtask(Task $task, TaskSubtask $subtask)
    {
        abort_if($task->household_id !== $this->household()->id, 403);
        $subtask->update(['is_done' => !$subtask->is_done]);

        // Auto-compléter la tâche si toutes les sous-tâches sont faites
        if ($task->subtasks()->count() > 0 && $task->subtasks()->where('is_done', false)->count() === 0) {
            if (! $task->assigned_to) {
                $task->update(['status' => 'done', 'assigned_to' => auth()->id()]);
                $task->assigned_to = auth()->id();
            } else {
                $task->update(['status' => 'done']);
            }
            if ($task->points > 0) {
                $this->addPoints($this->household(), $task->assigned_to, $task->points);
            }
        }

        return back();
    }

    public function destroySubtask(Task $task, TaskSubtask $subtask)
    {
        abort_if($task->household_id !== $this->household()->id, 403);
        $subtask->delete();

        return back();
    }

    // Commentaires
    public function storeComment(Request $request, Task $task)
    {
        abort_if($task->household_id !== $this->household()->id, 403);

        $data = $request->validate(['content' => 'required|string|max:1000']);

        TaskComment::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'content' => $data['content'],
        ]);

        return back();
    }

    public function destroyComment(Task $task, TaskComment $comment)
    {
        abort_if($task->household_id !== $this->household()->id, 403);
        abort_if($comment->user_id !== auth()->id(), 403);
        $comment->delete();

        return back();
    }

    public function export(Request $request)
    {
        $household = $this->household();
        $type      = $request->input('type', 'adulte');

        $tasks = $household->tasks()
            ->where('type', $type)
            ->with(['assignedTo'])
            ->orderBy('due_date')
            ->get();

        $filename = "taches_{$type}_" . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($tasks) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Titre', 'Statut', 'Priorité', 'Assigné à', 'Échéance', 'Points'], ';');
            $statusLabels   = ['pending' => 'À faire', 'in_progress' => 'En cours', 'done' => 'Terminé'];
            $priorityLabels = ['low' => 'Faible', 'medium' => 'Normal', 'high' => 'Urgent'];
            foreach ($tasks as $task) {
                fputcsv($handle, [
                    $task->title,
                    $statusLabels[$task->status] ?? $task->status,
                    $priorityLabels[$task->priority] ?? $task->priority,
                    $task->assignedTo?->name ?? '—',
                    $task->due_date?->format('d/m/Y') ?? '—',
                    $task->points ?? 0,
                ], ';');
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function createNextRecurrence(Task $task): void
    {
        $interval = max(1, $task->recurring_interval ?? 1);
        $base     = $task->due_date ?? now();

        $nextDue = match($task->recurring_frequency) {
            'daily'   => $base->copy()->addDays($interval),
            'weekly'  => $base->copy()->addWeeks($interval),
            'monthly' => $base->copy()->addMonths($interval),
            default   => $base->copy()->addDay(),
        };

        Task::create([
            'household_id'        => $task->household_id,
            'user_id'             => $task->user_id,
            'assigned_to'         => $task->assigned_to,
            'title'               => $task->title,
            'description'         => $task->description,
            'type'                => $task->type,
            'status'              => 'pending',
            'priority'            => $task->priority,
            'subject'             => $task->subject,
            'due_date'            => $nextDue,
            'due_time'            => $task->due_time,
            'points'              => $task->points,
            'is_daily'            => $task->is_daily,
            'is_recurring'        => true,
            'recurring_frequency' => $task->recurring_frequency,
            'recurring_interval'  => $task->recurring_interval,
            'recurring_days'      => $task->recurring_days,
        ]);
    }
}
