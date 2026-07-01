<?php

namespace App\Http\Controllers;

use App\Models\SchoolGrade;
use App\Models\SchoolHomework;
use App\Models\SchoolProfile;
use App\Models\SchoolTeacher;
use App\Http\Requests\School\StoreGradeRequest;
use App\Http\Requests\School\StoreSchoolProfileRequest;
use App\Http\Requests\School\StoreTeacherRequest;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function index(Request $request)
    {
        $household = $this->household();
        $profiles  = $household->schoolProfiles()->with(['child','grades','teachers','homeworks'])->get();
        $members   = $household->members;
        $selected  = $request->input('child');

        $profile = $selected
            ? $profiles->firstWhere('user_id', $selected)
            : $profiles->first();

        return view('school.index', compact('profiles', 'members', 'profile', 'household'));
    }

    public function storeProfile(StoreSchoolProfileRequest $request)
    {
        $data = $request->validated();
        $data['household_id'] = $this->household()->id;

        SchoolProfile::updateOrCreate(
            ['household_id' => $data['household_id'], 'user_id' => $data['user_id']],
            $data
        );

        return back()->with('success', 'Profil scolaire mis à jour.');
    }

    public function storeGrade(StoreGradeRequest $request, SchoolProfile $profile)
    {
        $this->authorize('manage', $profile);

        $data = $request->validated();
        $data['school_profile_id'] = $profile->id;

        SchoolGrade::create($data);
        return back()->with('success', 'Note ajoutée.');
    }

    public function destroyGrade(SchoolProfile $profile, SchoolGrade $grade)
    {
        $this->authorize('manage', $profile);
        $grade->delete();
        return back();
    }

    public function storeTeacher(StoreTeacherRequest $request, SchoolProfile $profile)
    {
        $this->authorize('manage', $profile);

        $data = $request->validated();
        $data['school_profile_id'] = $profile->id;

        SchoolTeacher::create($data);
        return back()->with('success', 'Professeur ajouté.');
    }

    public function destroyTeacher(SchoolProfile $profile, SchoolTeacher $teacher)
    {
        $this->authorize('manage', $profile);
        $teacher->delete();
        return back();
    }

    public function storeHomework(Request $request, SchoolProfile $profile)
    {
        $this->authorize('manage', $profile);

        $data = $request->validate([
            'subject'     => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'due_date'    => 'nullable|date',
        ]);

        SchoolHomework::create(array_merge($data, ['school_profile_id' => $profile->id]));

        return back()->with('success', 'Devoir ajouté !');
    }

    public function toggleHomework(SchoolProfile $profile, SchoolHomework $homework)
    {
        $this->authorize('manage', $profile);
        $homework->update(['is_done' => !$homework->is_done]);
        return back();
    }

    public function destroyHomework(SchoolProfile $profile, SchoolHomework $homework)
    {
        $this->authorize('manage', $profile);
        $homework->delete();
        return back();
    }
}
