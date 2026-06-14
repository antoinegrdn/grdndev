<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseRequest;
use App\Models\Warehouse;

class WarehouseController extends Controller
{
    public function index()
    {
        // (Optionnel) $this->authorize('viewAny', Warehouse::class);

        $warehouses = Warehouse::orderBy('name')->paginate(12);
        return view('warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        // (Optionnel) $this->authorize('create', Warehouse::class);

        return view('warehouses.create');
    }

    public function store(WarehouseRequest $request)
    {
        // (Optionnel) $this->authorize('create', Warehouse::class);

        Warehouse::create([
            'name' => $request->name,
            'location_note' => $request->location_note,
            'is_active' => (bool) $request->boolean('is_active', true),
        ]);

        return redirect()->route('warehouses.index')->with('ok', 'Stock créé.');
    }

    public function edit(Warehouse $warehouse)
    {
        // (Optionnel) $this->authorize('update', $warehouse);

        return view('warehouses.edit', compact('warehouse'));
    }

    public function update(WarehouseRequest $request, Warehouse $warehouse)
    {
        // (Optionnel) $this->authorize('update', $warehouse);

        $warehouse->update([
            'name' => $request->name,
            'location_note' => $request->location_note,
            'is_active' => (bool) $request->boolean('is_active', true),
        ]);

        return redirect()->route('warehouses.index')->with('ok', 'Stock mis à jour.');
    }

    public function destroy(Warehouse $warehouse)
    {
        // (Optionnel) $this->authorize('delete', $warehouse);

        $warehouse->delete();

        return redirect()->route('warehouses.index')->with('ok', 'Stock supprimé.');
    }
}