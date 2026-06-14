<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequest;
use App\Models\ChecklistTaskItem;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('property')
            ->where('user_id', Auth::id())
            ->orderBy('checkin_date')
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        return view('reservations.create', [
            'reservation' => new Reservation(),
            'properties' => Auth::user()->properties()->orderBy('name')->get(),
        ]);
    }

    public function store(ReservationRequest $request)
    {
        $data = $request->validated();
        $this->authorizeProperty($data['property_id']);
        $data = $this->withFinancialTotals($data);

        $reservation = Reservation::create($data + ['user_id' => Auth::id()]);
        $this->syncAutomaticTasks($reservation);

        return redirect()->route('reservations.index')->with('success', 'Reservation creee avec ses taches automatiques.');
    }

    public function show(Reservation $reservation)
    {
        $this->authorizeOwner($reservation);
        $reservation->load(['property', 'tasks.assignee']);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $this->authorizeOwner($reservation);
        return view('reservations.edit', [
            'reservation' => $reservation,
            'properties' => Auth::user()->properties()->orderBy('name')->get(),
        ]);
    }

    public function update(ReservationRequest $request, Reservation $reservation)
    {
        $this->authorizeOwner($reservation);
        $data = $request->validated();
        $this->authorizeProperty($data['property_id']);
        $data = $this->withFinancialTotals($data);
        $reservation->update($data);
        $this->syncAutomaticTasks($reservation->fresh());

        return redirect()->route('reservations.index')->with('success', 'Reservation mise a jour avec ses taches automatiques.');
    }

    public function destroy(Reservation $reservation)
    {
        $this->authorizeOwner($reservation);
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservation supprimee.');
    }

    private function syncAutomaticTasks(Reservation $reservation): void
    {
        $property = $reservation->property()->with('checklistItems')->first();

        $tasks = [
            [
                'type' => 'cleaning',
                'title' => 'Menage apres depart - '.$reservation->guest_name,
                'description' => 'Nettoyer et remettre le logement en ordre apres le checkout.',
                'due_at' => Carbon::parse($reservation->checkout_date)->setTimeFromTimeString($property->checkout_time)->addMinutes(30),
            ],
            [
                'type' => 'inspection',
                'title' => 'Inspection avant arrivee - '.$reservation->guest_name,
                'description' => 'Verifier l etat general du logement avant l arrivee.',
                'due_at' => Carbon::parse($reservation->checkin_date)->setTimeFromTimeString($property->checkin_time)->subHour(),
            ],
            [
                'type' => 'preparation',
                'title' => 'Preparation arrivee - '.$reservation->guest_name,
                'description' => 'Verifier consommables, linge, acces et informations invite.',
                'due_at' => Carbon::parse($reservation->checkin_date)->setTimeFromTimeString($property->checkin_time)->subHours(2),
            ],
        ];

        foreach ($tasks as $taskData) {
            $task = Task::firstOrNew([
                'reservation_id' => $reservation->id,
                'type' => $taskData['type'],
            ]);

            $task->fill($taskData + [
                'property_id' => $reservation->property_id,
                'status' => $task->exists ? $task->status : 'pending',
            ]);
            $task->save();

            if ($task->type === 'cleaning') {
                $checklistItemIds = $property->checklistItems->pluck('id');
                $task->checklistTaskItems()
                    ->whereNotIn('checklist_item_id', $checklistItemIds)
                    ->delete();

                foreach ($property->checklistItems as $item) {
                    ChecklistTaskItem::firstOrCreate([
                        'task_id' => $task->id,
                        'checklist_item_id' => $item->id,
                    ], [
                        'is_done' => false,
                    ]);
                }
            }
        }
    }

    private function withFinancialTotals(array $data): array
    {
        $reservation = new Reservation($data);
        $reservation->applyPropertyPricing(Property::findOrFail($data['property_id']));

        $data['surplus_amount'] = $reservation->surplus_amount;
        $data['total_amount'] = $reservation->total_amount;
        $data['cleaning_fee'] = $reservation->cleaning_fee;
        $data['platform_fee'] = $reservation->platform_fee;
        $data['net_amount'] = $reservation->net_amount;

        return $data;
    }

    private function authorizeOwner(Reservation $reservation): void
    {
        abort_unless($reservation->user_id === Auth::id(), 403);
    }

    private function authorizeProperty(int $propertyId): void
    {
        abort_unless(Property::where('id', $propertyId)->where('user_id', Auth::id())->exists(), 403);
    }
}
