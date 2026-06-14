<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Company;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        abort_if(!auth()->user()->organization_id, 403);

        $companyId  = $request->integer('company_id') ?: null;
        $locationId = $request->integer('location_id') ?: null;
        $status     = $request->string('status')->toString() ?: null;
        $mois       = $request->string('mois')->toString() ?: now()->format('Y-m');

        $companies = Company::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        [$annee, $numMois] = array_map('intval', explode('-', $mois . '-0'));

        $appointments = Appointment::with(['company', 'location', 'creator'])
            ->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($locationId, fn($q) => $q->where('location_id', $locationId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->whereYear('start_at', $annee)
            ->whereMonth('start_at', $numMois)
            ->orderBy('start_at')
            ->get();

        $statuts = Appointment::STATUTS;

        return view('appointments.index', compact(
            'appointments', 'companies', 'locations',
            'companyId', 'locationId', 'status', 'mois', 'statuts'
        ));
    }

    public function create()
    {
        

        $companies = Company::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $statuts   = Appointment::STATUTS;

        return view('appointments.create', compact('companies', 'locations', 'statuts'));
    }

    public function store(Request $request)
    {
        
        abort_if(!auth()->user()->organization_id, 403);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'company_id'  => ['nullable', Rule::exists('companies', 'id')],
            'location_id' => ['nullable', Rule::exists('locations', 'id')],
            'description' => ['nullable', 'string'],
            'start_at'    => ['required', 'date'],
            'end_at'      => ['nullable', 'date', 'after_or_equal:start_at'],
            'status'      => ['required', Rule::in(array_keys(Appointment::STATUTS))],
        ]);

        $data['created_by'] = auth()->id();

        Appointment::create($data);

        return redirect()->route('appointments.index')->with('ok', 'Rendez-vous créé.');
    }

    public function show(Appointment $appointment)
    {
        abort_if(!auth()->user()->organization_id, 403);

        $appointment->load(['company', 'location', 'creator']);
        $statuts = Appointment::STATUTS;
        $badges  = Appointment::STATUT_BADGES;

        return view('appointments.show', compact('appointment', 'statuts', 'badges'));
    }

    public function edit(Appointment $appointment)
    {
        

        $companies = Company::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $statuts   = Appointment::STATUTS;

        return view('appointments.edit', compact('appointment', 'companies', 'locations', 'statuts'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'company_id'  => ['nullable', Rule::exists('companies', 'id')],
            'location_id' => ['nullable', Rule::exists('locations', 'id')],
            'description' => ['nullable', 'string'],
            'start_at'    => ['required', 'date'],
            'end_at'      => ['nullable', 'date', 'after_or_equal:start_at'],
            'status'      => ['required', Rule::in(array_keys(Appointment::STATUTS))],
        ]);

        $appointment->update($data);

        return redirect()->route('appointments.show', $appointment)->with('ok', 'Rendez-vous mis à jour.');
    }

    public function destroy(Appointment $appointment)
    {
        

        $appointment->delete();

        return redirect()->route('appointments.index')->with('ok', 'Rendez-vous supprimé.');
    }
}
