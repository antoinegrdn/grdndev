<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $locations = Location::where('organization_id', auth()->user()->organization_id)
            ->orderBy('name')
            ->get();

        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        return view('locations.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'name' => ['required','string','max:140'],
            'address' => ['nullable','string','max:255'],
        ]);

        $data['organization_id'] = auth()->user()->organization_id;

        Location::create($data);

        return redirect()->route('locations.index')->with('ok', 'Localisation créée.');
    }

    public function edit(Location $location)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        abort_unless($location->organization_id === auth()->user()->organization_id, 404);

        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        abort_unless($location->organization_id === auth()->user()->organization_id, 404);

        $data = $request->validate([
            'name' => ['required','string','max:140'],
            'address' => ['nullable','string','max:255'],
        ]);

        $location->update($data);

        return redirect()->route('locations.index')->with('ok', 'Localisation modifiée.');
    }
}
