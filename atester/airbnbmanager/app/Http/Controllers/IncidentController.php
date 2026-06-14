<?php

namespace App\Http\Controllers;

use App\Http\Requests\IncidentRequest;
use App\Models\Incident;
use App\Models\Property;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class IncidentController extends Controller
{
    public function index()
    {
        $propertyIds = Auth::user()->properties()->pluck('id');
        $incidents = Incident::with(['property', 'reservation'])
            ->whereIn('property_id', $propertyIds)
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->latest()
            ->paginate(10);

        return view('incidents.index', compact('incidents'));
    }

    public function create()
    {
        return view('incidents.create', $this->formData(new Incident()));
    }

    public function store(IncidentRequest $request)
    {
        $data = $request->validated();
        $this->authorizeProperty($data['property_id']);
        Incident::create($data);

        return redirect()->route('incidents.index')->with('success', 'Incident cree.');
    }

    public function show(Incident $incident)
    {
        $this->authorizeProperty($incident->property_id);
        $incident->load(['property', 'reservation']);
        return view('incidents.show', compact('incident'));
    }

    public function edit(Incident $incident)
    {
        $this->authorizeProperty($incident->property_id);
        return view('incidents.edit', $this->formData($incident));
    }

    public function update(IncidentRequest $request, Incident $incident)
    {
        $this->authorizeProperty($incident->property_id);
        $data = $request->validated();
        $this->authorizeProperty($data['property_id']);
        $incident->update($data);

        return redirect()->route('incidents.index')->with('success', 'Incident mis a jour.');
    }

    public function destroy(Incident $incident)
    {
        $this->authorizeProperty($incident->property_id);
        $incident->delete();

        return redirect()->route('incidents.index')->with('success', 'Incident supprime.');
    }

    private function formData(Incident $incident): array
    {
        $propertyIds = Auth::user()->properties()->pluck('id');

        return [
            'incident' => $incident,
            'properties' => Auth::user()->properties()->orderBy('name')->get(),
            'reservations' => Reservation::whereIn('property_id', $propertyIds)->orderByDesc('checkin_date')->get(),
        ];
    }

    private function authorizeProperty(int $propertyId): void
    {
        abort_unless(Property::where('id', $propertyId)->where('user_id', Auth::id())->exists(), 403);
    }
}
