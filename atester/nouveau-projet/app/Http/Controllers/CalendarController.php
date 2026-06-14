<?php

namespace App\Http\Controllers;

use App\Services\InterventionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function __construct(private InterventionService $interventionService) {}

    public function index()
    {
        $org = Auth::user()->organization;
        $technicians = $org->getTechnicians();
        return view('calendar.index', compact('technicians'));
    }

    public function events(Request $request)
    {
        $org = Auth::user()->organization;

        $start = $request->get('start', now()->startOfMonth()->toDateString());
        $end = $request->get('end', now()->endOfMonth()->toDateString());
        $technicianId = $request->get('technician_id');

        $technician = null;
        if ($technicianId) {
            $technician = $org->users()->find($technicianId);
        }

        // Technicians only see their own
        $user = Auth::user();
        if ($user->isTechnician()) {
            $technician = $user;
        }

        $events = $this->interventionService->getCalendarEvents($org, $start, $end, $technician);

        return response()->json($events);
    }

    // Drag & drop reschedule
    public function reschedule(Request $request, int $interventionId)
    {
        $request->validate([
            'start' => ['required', 'date'],
        ]);

        $org = Auth::user()->organization;
        $intervention = $org->interventions()->findOrFail($interventionId);

        $this->authorize('update', $intervention);

        $intervention->update(['scheduled_at' => $request->start]);

        return response()->json(['success' => true]);
    }
}
