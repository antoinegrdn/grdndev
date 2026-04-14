<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reminder;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    // Rappels automatiques par catégorie : [type_rappel, jours_avant, label]
    private const AUTO_REMINDERS = [
        'ct_auto'     => ['facture',  30, 'Contrôle technique auto à prévoir'],
        'ct_moto'     => ['facture',  30, 'Contrôle technique moto à prévoir'],
        'rdv_garage'  => ['rdv',       7, 'RDV garage dans 1 semaine'],
        'rdv_medical' => ['rdv',       3, 'RDV médical dans 3 jours'],
        'anniversaire'=> ['autre',     7, 'Anniversaire dans 1 semaine'],
        'ecole'       => ['devoir',    1, 'Événement école demain'],
        'vacances'    => ['autre',     7, 'Vacances dans 1 semaine'],
    ];

    private function household()
    {
        return auth()->user()->currentHousehold();
    }

    public function index(Request $request)
    {
        $household = $this->household();
        $members   = $household->members;

        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $events = $household->events()
            ->whereYear('start_at', $year)
            ->whereMonth('start_at', $month)
            ->with(['creator', 'assignedTo'])
            ->get();

        return view('calendar.index', compact('household', 'events', 'members', 'month', 'year'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|in:rdv_medical,ecole,sport,sortie,ct_auto,ct_moto,rdv_garage,anniversaire,vacances,travail,maison,autre',
            'start_at'    => 'required|date',
            'end_at'      => 'nullable|date|after_or_equal:start_at',
            'all_day'     => 'boolean',
            'color'       => 'nullable|string|max:7',
            'location'    => 'nullable|string|max:255',
            'assigned_to' => 'nullable|exists:users,id',
            'auto_reminder' => 'nullable|boolean',
        ]);

        $household = $this->household();
        $data['household_id'] = $household->id;
        $data['user_id']      = auth()->id();
        $data['all_day']      = $request->boolean('all_day');

        $event = Event::create($data);

        // Rappel automatique si la case est cochée OU si la catégorie a un rappel par défaut
        $autoReminder = $request->boolean('auto_reminder', true);
        if ($autoReminder && isset(self::AUTO_REMINDERS[$data['category']])) {
            [$type, $daysBefore, $label] = self::AUTO_REMINDERS[$data['category']];
            $remindAt = \Carbon\Carbon::parse($data['start_at'])->subDays($daysBefore);

            if ($remindAt->isFuture()) {
                Reminder::create([
                    'household_id'   => $household->id,
                    'user_id'        => auth()->id(),
                    'title'          => $label . ' : ' . $data['title'],
                    'type'           => $type,
                    'remind_at'      => $remindAt,
                    'remindable_id'  => $event->id,
                    'remindable_type'=> Event::class,
                ]);

                return back()->with('success', 'Événement ajouté ! Un rappel automatique a été créé ' . $daysBefore . ' jours avant.');
            }
        }

        return back()->with('success', 'Événement ajouté !');
    }

    public function update(Request $request, Event $event)
    {
        abort_if($event->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|in:rdv_medical,ecole,sport,sortie,ct_auto,ct_moto,rdv_garage,anniversaire,vacances,travail,maison,autre',
            'start_at'    => 'required|date',
            'end_at'      => 'nullable|date',
            'all_day'     => 'boolean',
            'color'       => 'nullable|string|max:7',
            'location'    => 'nullable|string|max:255',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        $data['all_day'] = $request->boolean('all_day');

        $event->update($data);

        return back()->with('success', 'Événement mis à jour.');
    }

    public function destroy(Event $event)
    {
        abort_if($event->household_id !== $this->household()->id, 403);
        $event->delete();

        return back()->with('success', 'Événement supprimé.');
    }

    public function apiEvents(Request $request)
    {
        $household = $this->household();
        $events = $household->events()
            ->with('assignedTo')
            ->get()
            ->map(fn($e) => [
                'id'    => $e->id,
                'title' => $e->title,
                'start' => $e->start_at->toIso8601String(),
                'end'   => $e->end_at?->toIso8601String(),
                'color' => $e->color,
                'allDay'=> $e->all_day,
                'extendedProps' => [
                    'category'    => $e->category,
                    'location'    => $e->location,
                    'description' => $e->description,
                    'assigned_to' => $e->assignedTo?->name,
                ],
            ]);

        return response()->json($events);
    }
}
