<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reminder;
use App\Http\Requests\Calendar\StoreEventRequest;
use App\Http\Requests\Calendar\UpdateEventRequest;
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

    private function formatCalendarEvent(Event $event): array
    {
        return [
            'id'    => $event->id,
            'title' => $event->title,
            'start' => \Carbon\Carbon::parse($event->start_at->format('Y-m-d H:i:s'), 'Europe/Paris')->utc()->toIso8601String(),
            'end'   => $event->end_at ? \Carbon\Carbon::parse($event->end_at->format('Y-m-d H:i:s'), 'Europe/Paris')->utc()->toIso8601String() : null,
            'color' => $event->color,
            'allDay'=> $event->all_day,
            'extendedProps' => [
                'category'       => $event->category,
                'location'       => $event->location,
                'description'    => $event->description,
                'assigned_to'    => $event->assignedTo?->name,
                'assigned_to_id' => $event->assigned_to,
                'start_local'    => $event->start_at->format('Y-m-d\TH:i'),
                'end_local'      => $event->end_at?->format('Y-m-d\TH:i'),
                'time_label'     => $event->start_at->format('H\hi'),
            ],
        ];
    }

    public function index(Request $request)
    {
        $household = $this->household();
        $members   = $household->members;

        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $events = $household->events()
            ->with(['creator', 'assignedTo'])
            ->get();

        $calendarEvents = $events->map(fn($event) => $this->formatCalendarEvent($event));

        return view('calendar.index', compact('household', 'events', 'calendarEvents', 'members', 'month', 'year'));
    }

    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();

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

    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorize('manage', $event);

        $data = $request->validated();
        $data['all_day'] = $request->boolean('all_day');

        $event->update($data);

        return back()->with('success', 'Événement mis à jour.');
    }

    public function destroy(Event $event)
    {
        $this->authorize('manage', $event);
        $event->delete();

        return back()->with('success', 'Événement supprimé.');
    }

    public function apiEvents(Request $request)
    {
        $events = $this->household()
            ->events()
            ->with('assignedTo')
            ->get()
            ->map(fn($event) => $this->formatCalendarEvent($event));

        return response()->json($events);
    }
}
