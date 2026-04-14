<?php

namespace App\Http\Controllers;

use App\Models\SchoolGrade;
use App\Models\SchoolProfile;
use App\Models\SchoolTeacher;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    private function household() { return auth()->user()->currentHousehold(); }

    public function index(Request $request)
    {
        $household = $this->household();
        $profiles  = $household->schoolProfiles()->with(['child','grades','teachers'])->get();
        $members   = $household->members;
        $selected  = $request->input('child');

        $profile = $selected
            ? $profiles->firstWhere('user_id', $selected)
            : $profiles->first();

        return view('school.index', compact('profiles', 'members', 'profile', 'household'));
    }

    public function storeProfile(Request $request)
    {
        $data = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'school_name'   => 'nullable|string|max:255',
            'class'         => 'nullable|string|max:50',
            'class_teacher' => 'nullable|string|max:255',
            'notes'         => 'nullable|string',
        ]);
        $data['household_id'] = $this->household()->id;

        SchoolProfile::updateOrCreate(
            ['household_id' => $data['household_id'], 'user_id' => $data['user_id']],
            $data
        );

        return back()->with('success', 'Profil scolaire mis à jour.');
    }

    public function storeGrade(Request $request, SchoolProfile $profile)
    {
        abort_if($profile->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'subject'   => 'required|string|max:100',
            'grade'     => 'required|numeric|min:0',
            'max_grade' => 'required|numeric|min:1',
            'trimester' => 'required|in:1,2,3',
            'date'      => 'required|date',
            'title'     => 'nullable|string|max:255',
            'notes'     => 'nullable|string',
        ]);
        $data['school_profile_id'] = $profile->id;

        SchoolGrade::create($data);
        return back()->with('success', 'Note ajoutée.');
    }

    public function destroyGrade(SchoolProfile $profile, SchoolGrade $grade)
    {
        abort_if($profile->household_id !== $this->household()->id, 403);
        $grade->delete();
        return back();
    }

    public function storeTeacher(Request $request, SchoolProfile $profile)
    {
        abort_if($profile->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'subject' => 'required|string|max:100',
            'email'   => 'nullable|email',
            'phone'   => 'nullable|string|max:20',
            'notes'   => 'nullable|string',
        ]);
        $data['school_profile_id'] = $profile->id;

        SchoolTeacher::create($data);
        return back()->with('success', 'Professeur ajouté.');
    }

    public function destroyTeacher(SchoolProfile $profile, SchoolTeacher $teacher)
    {
        abort_if($profile->household_id !== $this->household()->id, 403);
        $teacher->delete();
        return back();
    }
}
