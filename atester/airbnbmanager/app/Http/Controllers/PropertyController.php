<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyRequest;
use App\Models\ChecklistItem;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Auth::user()->properties()->latest()->paginate(10);
        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create', ['property' => new Property()]);
    }

    public function store(PropertyRequest $request)
    {
        $request->user()->properties()->create($this->normalizedPropertyData($request));
        return redirect()->route('properties.index')->with('success', 'Bien cree.');
    }

    public function show(Property $property)
    {
        $this->authorizeOwner($property);
        $property->load(['reservations', 'tasks', 'checklistItems', 'stocks']);
        return view('properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $this->authorizeOwner($property);
        return view('properties.edit', compact('property'));
    }

    public function update(PropertyRequest $request, Property $property)
    {
        $this->authorizeOwner($property);
        $property->update($this->normalizedPropertyData($request));
        $this->recalculatePropertyReservations($property->fresh());

        return redirect()->route('properties.index')->with('success', 'Bien mis a jour et revenus recalcules.');
    }

    public function destroy(Property $property)
    {
        $this->authorizeOwner($property);
        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Bien supprime.');
    }

    public function storeChecklistItem(Request $request, Property $property)
    {
        $this->authorizeOwner($property);
        $data = $request->validate(['title' => ['required', 'string', 'max:255']]);
        $property->checklistItems()->create($data);

        return back()->with('success', 'Element de checklist ajoute.');
    }

    public function destroyChecklistItem(Property $property, ChecklistItem $checklistItem)
    {
        $this->authorizeOwner($property);
        abort_unless($checklistItem->property_id === $property->id, 403);
        $checklistItem->delete();

        return back()->with('success', 'Element de checklist supprime.');
    }

    private function authorizeOwner(Property $property): void
    {
        abort_unless($property->user_id === Auth::id(), 403);
    }

    private function normalizedPropertyData(PropertyRequest $request): array
    {
        $data = $request->validated();

        foreach (['nightly_price', 'platform_fee_percent', 'cleaning_cost', 'supplies_cost'] as $field) {
            $data[$field] = (float) ($data[$field] ?? 0);
        }

        return $data;
    }

    private function recalculatePropertyReservations(Property $property): void
    {
        $property->reservations()->each(function ($reservation) use ($property) {
            $reservation->applyPropertyPricing($property);
            $reservation->save();
        });
    }
}
