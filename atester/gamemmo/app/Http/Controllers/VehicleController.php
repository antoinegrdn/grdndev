<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleMaintenance;
use App\Http\Requests\Vehicle\StoreMaintenanceRequest;
use App\Http\Requests\Vehicle\StoreVehicleRequest;
use App\Http\Requests\Vehicle\UpdateVehicleRequest;

class VehicleController extends Controller
{
    public function index()
    {
        $household = $this->household();
        $vehicles  = $household->vehicles()->with(['user','maintenances'])->get();
        $members   = $household->members;

        return view('vehicles.index', compact('vehicles', 'members', 'household'));
    }

    public function store(StoreVehicleRequest $request)
    {
        $data = $request->validated();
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
        $this->authorize('manage', $vehicle);
        $vehicle->load('maintenances','user');
        return view('vehicles.show', compact('vehicle'));
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        $this->authorize('manage', $vehicle);

        $data = $request->validated();
        $vehicle->update($data);

        return back()->with('success', 'Véhicule mis à jour.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $this->authorize('manage', $vehicle);
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Véhicule supprimé.');
    }

    public function storeMaintenance(StoreMaintenanceRequest $request, Vehicle $vehicle)
    {
        $this->authorize('manage', $vehicle);

        $data = $request->validated();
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
        $this->authorize('manage', $vehicle);
        $maintenance->delete();
        return back();
    }
}
