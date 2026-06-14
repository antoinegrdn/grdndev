<?php

namespace Tests\Feature;

use App\Models\SchoolGrade;
use App\Models\SchoolProfile;
use App\Models\SchoolTeacher;
use Tests\TestCase;

class SchoolTest extends TestCase
{
    public function test_user_can_store_school_profile(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/school/profiles', [
            'user_id'     => $user->id,
            'school_name' => 'École Victor Hugo',
            'class'       => 'CM2',
        ])->assertRedirect();

        $this->assertDatabaseHas('school_profiles', [
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'school_name'  => 'École Victor Hugo',
        ]);
    }

    public function test_school_profile_upserts_on_duplicate(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        SchoolProfile::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'class'        => 'CM1',
        ]);

        $this->post('/school/profiles', [
            'user_id' => $user->id,
            'class'   => 'CM2',
        ])->assertRedirect();

        $this->assertDatabaseHas('school_profiles', [
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'class'        => 'CM2',
        ]);

        $this->assertSame(1, SchoolProfile::where([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ])->count());
    }

    public function test_user_can_add_grade(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $profile = SchoolProfile::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->post("/school/profiles/{$profile->id}/grades", [
            'subject'   => 'Mathématiques',
            'grade'     => 15,
            'max_grade' => 20,
            'trimester' => 1,
            'date'      => now()->format('Y-m-d'),
        ])->assertRedirect();

        $this->assertDatabaseHas('school_grades', [
            'school_profile_id' => $profile->id,
            'subject'           => 'Mathématiques',
        ]);
    }

    public function test_user_can_delete_grade(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $profile = SchoolProfile::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $grade = SchoolGrade::create([
            'school_profile_id' => $profile->id,
            'subject'           => 'Français',
            'grade'             => 14,
            'max_grade'         => 20,
            'trimester'         => 1,
            'date'              => now()->format('Y-m-d'),
        ]);

        $this->delete("/school/profiles/{$profile->id}/grades/{$grade->id}")->assertRedirect();

        $this->assertDatabaseMissing('school_grades', ['id' => $grade->id]);
    }

    public function test_user_can_add_teacher(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $profile = SchoolProfile::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->post("/school/profiles/{$profile->id}/teachers", [
            'name'    => 'M. Dupont',
            'subject' => 'Histoire',
        ])->assertRedirect();

        $this->assertDatabaseHas('school_teachers', [
            'school_profile_id' => $profile->id,
            'name'              => 'M. Dupont',
        ]);
    }

    public function test_user_can_delete_teacher(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $profile = SchoolProfile::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $teacher = SchoolTeacher::create([
            'school_profile_id' => $profile->id,
            'name'              => 'Mme Martin',
            'subject'           => 'Sciences',
        ]);

        $this->delete("/school/profiles/{$profile->id}/teachers/{$teacher->id}")->assertRedirect();

        $this->assertDatabaseMissing('school_teachers', ['id' => $teacher->id]);
    }

    public function test_user_cannot_add_grade_to_profile_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $profile = SchoolProfile::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->post("/school/profiles/{$profile->id}/grades", [
            'subject'   => 'Hack',
            'grade'     => 20,
            'max_grade' => 20,
            'trimester' => 1,
            'date'      => now()->format('Y-m-d'),
        ])->assertStatus(403);
    }
}
