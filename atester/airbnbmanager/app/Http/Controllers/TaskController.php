<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\ChecklistTaskItem;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $propertyIds = Auth::user()->properties()->pluck('id');
        $properties = Auth::user()->properties()->orderBy('name')->get();
        $selectedPropertyId = $request->integer('property_id');
        $query = Task::with(['property', 'reservation', 'assignee'])->whereIn('property_id', $propertyIds);

        if ($request->filled('date')) {
            $query->whereDate('tasks.due_at', $request->date('date'));
        }

        if ($selectedPropertyId) {
            abort_unless($propertyIds->contains($selectedPropertyId), 403);
            $query->where('tasks.property_id', $selectedPropertyId);
        }

        return view('tasks.index', [
            'tasks' => $query
                ->join('properties', 'tasks.property_id', '=', 'properties.id')
                ->select('tasks.*')
                ->orderBy('properties.name')
                ->orderBy('tasks.due_at')
                ->paginate(15)
                ->withQueryString(),
            'properties' => $properties,
            'selectedPropertyId' => $selectedPropertyId,
        ]);
    }

    public function create()
    {
        return view('tasks.create', $this->formData(new Task()));
    }

    public function store(TaskRequest $request)
    {
        $data = $request->validated();
        $this->authorizeProperty($data['property_id']);
        $task = Task::create($data);
        $this->syncCleaningChecklist($task);

        return redirect()->route('tasks.index')->with('success', 'Tache creee.');
    }

    public function show(Task $task)
    {
        $this->authorizeTask($task);
        $task->load(['property', 'reservation', 'assignee', 'checklistTaskItems.checklistItem']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorizeTask($task);
        return view('tasks.edit', $this->formData($task));
    }

    public function update(TaskRequest $request, Task $task)
    {
        $this->authorizeTask($task);
        $data = $request->validated();
        $this->authorizeProperty($data['property_id']);
        $task->update($data);
        $this->syncCleaningChecklist($task);

        return redirect()->route('tasks.index')->with('success', 'Tache mise a jour.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tache supprimee.');
    }

    public function toggleChecklist(Request $request, Task $task)
    {
        $this->authorizeTask($task);
        $data = $request->validate([
            'items' => ['array'],
            'items.*' => ['integer', 'exists:checklist_task_items,id'],
        ]);

        $ids = collect($data['items'] ?? []);
        foreach ($task->checklistTaskItems as $item) {
            $item->update(['is_done' => $ids->contains($item->id)]);
        }

        return back()->with('success', 'Checklist mise a jour.');
    }

    public function planning(Request $request)
    {
        $propertyIds = Auth::user()->properties()->pluck('id');
        $tasks = Task::with('property')
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('due_at', [today()->subDays(3), today()->addDays(14)])
            ->orderBy('due_at')
            ->get()
            ->groupBy(fn (Task $task) => $task->due_at->format('Y-m-d'));

        return view('tasks.planning', compact('tasks'));
    }

    private function formData(Task $task): array
    {
        $propertyIds = Auth::user()->properties()->pluck('id');

        return [
            'task' => $task,
            'properties' => Auth::user()->properties()->orderBy('name')->get(),
            'reservations' => Reservation::whereIn('property_id', $propertyIds)->orderByDesc('checkin_date')->get(),
            'staff' => User::where('role', 'staff')->orWhere('id', Auth::id())->orderBy('name')->get(),
        ];
    }

    private function syncCleaningChecklist(Task $task): void
    {
        if ($task->type !== 'cleaning') {
            return;
        }

        $existing = $task->checklistTaskItems()->pluck('checklist_item_id');
        $items = Property::find($task->property_id)->checklistItems()->whereNotIn('id', $existing)->get();

        foreach ($items as $item) {
            ChecklistTaskItem::create([
                'task_id' => $task->id,
                'checklist_item_id' => $item->id,
                'is_done' => false,
            ]);
        }
    }

    private function authorizeTask(Task $task): void
    {
        $this->authorizeProperty($task->property_id);
    }

    private function authorizeProperty(int $propertyId): void
    {
        abort_unless(Property::where('id', $propertyId)->where('user_id', Auth::id())->exists(), 403);
    }
}
