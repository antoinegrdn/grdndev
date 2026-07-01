<?php

namespace Tests\Feature;

use App\Models\Vehicle;
use App\Models\VehicleMaintenance;
use Tests\TestCase;

class VehicleTest extends TestCase
{
    public function test_user_can_create_vehicle(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/vehicles', [
            'name' => 'Ma Peugeot',
            'type' => 'voiture',
        ])->assertRedirect();

        $this->assertDatabaseHas('vehicles', [
            'household_id' => $household->id,
            'name'         => 'Ma Peugeot',
            'type'         => 'voiture',
        ]);
    }

    public function test_vehicle_creation_requires_name_and_type(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/vehicles', [])->assertSessionHasErrors(['name', 'type']);
    }

    public function test_user_can_update_vehicle(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $vehicle = Vehicle::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->put("/vehicles/{$vehicle->id}", [
            'name'  => 'Renault Clio',
            'type'  => 'voiture',
            'brand' => 'Renault',
        ])->assertRedirect();

        $this->assertDatabaseHas('vehicles', ['id' => $vehicle->id, 'name' => 'Renault Clio']);
    }

    public function test_user_can_delete_vehicle(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $vehicle = Vehicle::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->delete("/vehicles/{$vehicle->id}")->assertRedirect();

        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
    }

    public function test_user_can_store_maintenance(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $vehicle = Vehicle::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->post("/vehicles/{$vehicle->id}/maintenances", [
            'type' => 'Vidange',
            'date' => now()->subMonth()->format('Y-m-d'),
        ])->assertRedirect();

        $this->assertDatabaseHas('vehicle_maintenances', [
            'vehicle_id' => $vehicle->id,
            'type'       => 'Vidange',
        ]);
    }

    public function test_user_can_delete_maintenance(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $vehicle = Vehicle::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $maintenance = VehicleMaintenance::create([
            'vehicle_id' => $vehicle->id,
            'type'       => 'CT',
            'date'       => now()->subYear()->format('Y-m-d'),
        ]);

        $this->delete("/vehicles/{$vehicle->id}/maintenances/{$maintenance->id}")->assertRedirect();

        $this->assertDatabaseMissing('vehicle_maintenances', ['id' => $maintenance->id]);
    }

    public function test_user_cannot_update_vehicle_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $vehicle = Vehicle::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->put("/vehicles/{$vehicle->id}", [
            'name' => 'Hack',
            'type' => 'voiture',
        ])->assertStatus(403);
    }

    public function test_user_cannot_delete_vehicle_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $vehicle = Vehicle::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->delete("/vehicles/{$vehicle->id}")->assertStatus(403);
    }
}
