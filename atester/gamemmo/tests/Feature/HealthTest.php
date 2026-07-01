<?php

namespace Tests\Feature;

use App\Models\HealthDoctor;
use App\Models\HealthRecord;
use App\Models\HealthVaccination;
use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_user_can_store_health_record(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/health/records', [
            'user_id'    => $user->id,
            'blood_type' => 'A+',
        ])->assertRedirect();

        $this->assertDatabaseHas('health_records', [
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'blood_type'   => 'A+',
        ]);
    }

    public function test_health_record_upserts_on_duplicate(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        HealthRecord::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'blood_type'   => 'O+',
        ]);

        $this->post('/health/records', [
            'user_id'    => $user->id,
            'blood_type' => 'B-',
        ])->assertRedirect();

        $this->assertDatabaseHas('health_records', [
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'blood_type'   => 'B-',
        ]);

        $this->assertSame(1, HealthRecord::where([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ])->count());
    }

    public function test_user_can_add_vaccination(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $record = HealthRecord::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->post("/health/records/{$record->id}/vaccinations", [
            'name' => 'Covid-19',
            'date' => '2023-01-15',
        ])->assertRedirect();

        $this->assertDatabaseHas('health_vaccinations', [
            'health_record_id' => $record->id,
            'name'             => 'Covid-19',
        ]);
    }

    public function test_user_can_delete_vaccination(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $record = HealthRecord::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $vaccination = HealthVaccination::factory()->create([
            'health_record_id' => $record->id,
        ]);

        $this->delete("/health/vaccinations/{$vaccination->id}")->assertRedirect();

        $this->assertDatabaseMissing('health_vaccinations', ['id' => $vaccination->id]);
    }

    public function test_user_can_add_doctor(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/health/doctors', [
            'name'      => 'Dr Martin',
            'specialty' => 'Médecin généraliste',
        ])->assertRedirect();

        $this->assertDatabaseHas('health_doctors', [
            'household_id' => $household->id,
            'name'         => 'Dr Martin',
        ]);
    }

    public function test_user_can_delete_doctor(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $doctor = HealthDoctor::factory()->create([
            'household_id' => $household->id,
        ]);

        $this->delete("/health/doctors/{$doctor->id}")->assertRedirect();

        $this->assertDatabaseMissing('health_doctors', ['id' => $doctor->id]);
    }

    public function test_user_cannot_add_vaccination_to_record_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $record = HealthRecord::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->post("/health/records/{$record->id}/vaccinations", [
            'name' => 'Hack',
            'date' => '2023-01-01',
        ])->assertStatus(403);
    }

    public function test_user_cannot_delete_doctor_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $doctor = HealthDoctor::factory()->create([
            'household_id' => $otherHousehold->id,
        ]);

        $this->delete("/health/doctors/{$doctor->id}")->assertStatus(403);
    }
}
