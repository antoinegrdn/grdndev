<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleMaintenance;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    private function household() { return auth()->user()->currentHousehold(); }

    public function index()
    {
        $household = $this->household();
        $vehicles  = $household->vehicles()->with(['user','maintenances'])->get();
        $members   = $household->members;

        return view('vehicles.index', compact('vehicles', 'members', 'household'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'type'              => 'required|in:voiture,moto,autre',
            'brand'             => 'nullable|string|max:100',
            'model'             => 'nullable|string|max:100',
            'year'              => 'nullable|integer|min:1900|max:2100',
            'plate'             => 'nullable|string|max:20',
            'color'             => 'nullable|string|max:50',
            'vin'               => 'nullable|string|max:50',
            'mileage'           => 'nullable|integer|min:0',
            'insurance_expiry'  => 'nullable|date',
            'ct_date'           => 'nullable|date',
            'next_ct_date'      => 'nullable|date',
            'user_id'           => 'nullable|exists:users,id',
            'notes'             => 'nullable|string',
        ]);
        $data['household_id'] = $this->household()->id;
        $data['user_id']      = $data['user_id'] ?? auth()->id();

        $vehicle = Vehicle::create($data);

        // Auto rappel CT si renseigné
        if (!empty($data['next_ct_date'])) {
            \App\Models\Reminder::create([
                'household_id'    => $this->household()->id,
                'user_id'         => auth()->id(),
                'title'           => 'CT ' . $vehicle->name . ' à prévoir',
                'type'            => 'facture',
                'remind_at'       => \Carbon\Carbon::parse($data['next_ct_date'])->subDays(30),
                'remindable_id'   => $vehicle->id,
                'remindable_type' => Vehicle::class,
            ]);
        }

        return back()->with('success', 'Véhicule ajouté !');
    }

    public function show(Vehicle $vehicle)
    {
        abort_if($vehicle->household_id !== $this->household()->id, 403);
        $vehicle->load('maintenances','user');
        return view('vehicles.show', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        abort_if($vehicle->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'brand'            => 'nullable|string|max:100',
            'model'            => 'nullable|string|max:100',
            'year'             => 'nullable|integer',
            'plate'            => 'nullable|string|max:20',
            'color'            => 'nullable|string|max:50',
            'mileage'          => 'nullable|integer',
            'insurance_expiry' => 'nullable|date',
            'ct_date'          => 'nullable|date',
            'next_ct_date'     => 'nullable|date',
            'notes'            => 'nullable|string',
        ]);
        $vehicle->update($data);

        return back()->with('success', 'Véhicule mis à jour.');
    }

    public function destroy(Vehicle $vehicle)
    {
        abort_if($vehicle->household_id !== $this->household()->id, 403);
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Véhicule supprimé.');
    }

    public function storeMaintenance(Request $request, Vehicle $vehicle)
    {
        abort_if($vehicle->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'type'          => 'required|string|max:255',
            'date'          => 'required|date',
            'mileage'       => 'nullable|integer',
            'cost'          => 'nullable|numeric',
            'garage'        => 'nullable|string|max:255',
            'next_date'     => 'nullable|date',
            'next_mileage'  => 'nullable|integer',
            'notes'         => 'nullable|string',
        ]);
        $data['vehicle_id'] = $vehicle->id;

        VehicleMaintenance::create($data);

        // Mettre à jour le kilométrage si fourni
        if (!empty($data['mileage']) && $data['mileage'] > ($vehicle->mileage ?? 0)) {
            $vehicle->update(['mileage' => $data['mileage']]);
        }

        return back()->with('success', 'Entretien enregistré.');
    }

    public function destroyMaintenance(Vehicle $vehicle, VehicleMaintenance $maintenance)
    {
        abort_if($vehicle->household_id !== $this->household()->id, 403);
        $maintenance->delete();
        return back();
    }
}
