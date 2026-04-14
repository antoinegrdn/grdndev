<?php

namespace App\Http\Controllers;

use App\Models\HealthDoctor;
use App\Models\HealthRecord;
use App\Models\HealthVaccination;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    private function household() { return auth()->user()->currentHousehold(); }

    public function index()
    {
        $household = $this->household();
        $records   = $household->healthRecords()->with(['user','vaccinations'])->get();
        $doctors   = $household->healthDoctors()->orderByDesc('is_family_doctor')->get();
        $members   = $household->members;

        return view('health.index', compact('records', 'doctors', 'members', 'household'));
    }

    public function storeRecord(Request $request)
    {
        $data = $request->validate([
            'user_id'              => 'required|exists:users,id',
            'blood_type'           => 'nullable|string|max:10',
            'allergies'            => 'nullable|string',
            'chronic_conditions'   => 'nullable|string',
            'current_medications'  => 'nullable|string',
            'birth_date'           => 'nullable|date',
            'social_security'      => 'nullable|string|max:20',
            'mutual_insurance'     => 'nullable|string|max:100',
            'notes'                => 'nullable|string',
        ]);

        $data['household_id'] = $this->household()->id;

        HealthRecord::updateOrCreate(
            ['household_id' => $data['household_id'], 'user_id' => $data['user_id']],
            $data
        );

        return back()->with('success', 'Fiche santé mise à jour.');
    }

    public function storeVaccination(Request $request, HealthRecord $record)
    {
        abort_if($record->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'date'      => 'required|date',
            'next_date' => 'nullable|date',
            'lot'       => 'nullable|string|max:50',
            'notes'     => 'nullable|string',
        ]);
        $data['health_record_id'] = $record->id;

        HealthVaccination::create($data);

        return back()->with('success', 'Vaccination ajoutée.');
    }

    public function destroyVaccination(HealthVaccination $vaccination)
    {
        abort_if($vaccination->record->household_id !== $this->household()->id, 403);
        $vaccination->delete();
        return back();
    }

    public function storeDoctor(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'specialty'        => 'required|string|max:100',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string|max:255',
            'city'             => 'nullable|string|max:100',
            'is_family_doctor' => 'boolean',
            'notes'            => 'nullable|string',
        ]);
        $data['household_id']    = $this->household()->id;
        $data['is_family_doctor'] = $request->boolean('is_family_doctor');

        HealthDoctor::create($data);

        return back()->with('success', 'Médecin ajouté.');
    }

    public function destroyDoctor(HealthDoctor $doctor)
    {
        abort_if($doctor->household_id !== $this->household()->id, 403);
        $doctor->delete();
        return back();
    }
}
