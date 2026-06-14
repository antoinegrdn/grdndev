<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Equipment::class);

        $org = Auth::user()->organization;

        $query = Equipment::forOrganization($org->id)->with('client');

        if ($request->search) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('serial_number', 'like', "%$s%")
                  ->orWhere('brand', 'like', "%$s%")
                  ->orWhereHas('client', fn($q) => $q->where('company_name', 'like', "%$s%"));
            });
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->maintenance === 'due') {
            $query->maintenanceDue();
        }

        $equipments = $query->orderBy('next_maintenance')->paginate(15)->withQueryString();

        return view('equipments.index', compact('equipments'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Equipment::class);

        $org = Auth::user()->organization;
        $clients = Client::forOrganization($org->id)->active()->orderBy('company_name')->get();
        $selectedClientId = $request->client_id;

        return view('equipments.create', compact('clients', 'selectedClientId'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Equipment::class);

        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:pompe,climatisation,chaudiere,filtre_piscine,electrique,autre'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'installation_date' => ['nullable', 'date'],
            'warranty_expires' => ['nullable', 'date'],
            'last_maintenance' => ['nullable', 'date'],
            'next_maintenance' => ['nullable', 'date'],
            'status' => ['required', 'in:operational,maintenance,defective,retired'],
        ]);

        $equipment = Equipment::create(array_merge($validated, [
            'organization_id' => Auth::user()->organization_id,
        ]));

        return redirect()->route('equipments.show', $equipment)
                         ->with('success', 'Équipement ajouté avec succès.');
    }

    public function show(Equipment $equipment)
    {
        $this->authorize('view', $equipment);
        $equipment->load('client');
        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $this->authorize('update', $equipment);
        $org = Auth::user()->organization;
        $clients = Client::forOrganization($org->id)->active()->orderBy('company_name')->get();
        return view('equipments.edit', compact('equipment', 'clients'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $this->authorize('update', $equipment);

        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:pompe,climatisation,chaudiere,filtre_piscine,electrique,autre'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'installation_date' => ['nullable', 'date'],
            'warranty_expires' => ['nullable', 'date'],
            'last_maintenance' => ['nullable', 'date'],
            'next_maintenance' => ['nullable', 'date'],
            'status' => ['required', 'in:operational,maintenance,defective,retired'],
        ]);

        $equipment->update($validated);

        return redirect()->route('equipments.show', $equipment)
                         ->with('success', 'Équipement mis à jour.');
    }

    public function destroy(Equipment $equipment)
    {
        $this->authorize('delete', $equipment);
        $equipment->delete();
        return redirect()->route('equipments.index')
                         ->with('success', 'Équipement supprimé.');
    }
}
