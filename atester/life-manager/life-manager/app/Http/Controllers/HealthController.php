<?php

namespace App\Http\Controllers;

use App\Models\HealthDoctor;
use App\Models\HealthRecord;
use App\Models\HealthVaccination;
use App\Http\Requests\Health\StoreDoctorRequest;
use App\Http\Requests\Health\StoreHealthRecordRequest;
use App\Http\Requests\Health\StoreVaccinationRequest;

class HealthController extends Controller
{
    public function index()
    {
        $household = $this->household();
        $records   = $household->healthRecords()->with(['user','vaccinations'])->get();
        $doctors   = $household->healthDoctors()->orderByDesc('is_family_doctor')->get();
        $members   = $household->members;

        return view('health.index', compact('records', 'doctors', 'members', 'household'));
    }

    public function storeRecord(StoreHealthRecordRequest $request)
    {
        $data = $request->validated();

        $data['household_id'] = $this->household()->id;

        HealthRecord::updateOrCreate(
            ['household_id' => $data['household_id'], 'user_id' => $data['user_id']],
            $data
        );

        return back()->with('success', 'Fiche santé mise à jour.');
    }

    public function storeVaccination(StoreVaccinationRequest $request, HealthRecord $record)
    {
        $this->authorize('manage', $record);

        $data = $request->validated();
        $data['health_record_id'] = $record->id;

        HealthVaccination::create($data);

        return back()->with('success', 'Vaccination ajoutée.');
    }

    public function destroyVaccination(HealthVaccination $vaccination)
    {
        $this->authorize('manage', $vaccination);
        $vaccination->delete();
        return back();
    }

    public function storeDoctor(StoreDoctorRequest $request)
    {
        $data = $request->validated();
        $data['household_id']    = $this->household()->id;
        $data['is_family_doctor'] = $request->boolean('is_family_doctor');

        HealthDoctor::create($data);

        return back()->with('success', 'Médecin ajouté.');
    }

    public function destroyDoctor(HealthDoctor $doctor)
    {
        $this->authorize('manage', $doctor);
        $doctor->delete();
        return back();
    }
}
