<?php

namespace App\Http\Controllers;

use App\Http\Requests\MeterRequest;
use App\Models\Meter;
use App\Models\Location;

class MeterController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Meter::class);

        $meters = Meter::with('location')
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(12);

        return view('meters.index', compact('meters'));
    }

    public function create()
    {
        $this->authorize('create', Meter::class);

        $locations = Location::orderBy('name')->get();

        return view('meters.create', compact('locations'));
    }

    public function store(MeterRequest $request)
    {
        $this->authorize('create', Meter::class);

        Meter::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('meters.index')->with('ok', 'Compteur créé.');
    }

    public function edit(Meter $meter)
    {
        $this->authorize('update', $meter);

        $locations = Location::orderBy('name')->get();

        return view('meters.edit', compact('meter', 'locations'));
    }

    public function update(MeterRequest $request, Meter $meter)
    {
        $this->authorize('update', $meter);

        $meter->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('meters.index')->with('ok', 'Compteur mis à jour.');
    }

    public function destroy(Meter $meter)
    {
        $this->authorize('delete', $meter);

        $meter->delete();

        return redirect()->route('meters.index')->with('ok', 'Compteur supprimé.');
    }
}
