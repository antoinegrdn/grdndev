<?php

namespace Tests\Feature;

use App\Models\MealPlan;
use Tests\TestCase;

class MealTest extends TestCase
{
    public function test_user_can_create_meal(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/meals', [
            'week_start'  => now()->startOfWeek()->format('Y-m-d'),
            'day_of_week' => 1,
            'meal_type'   => 'dinner',
            'title'       => 'Poulet rôti',
        ])->assertRedirect();

        $this->assertDatabaseHas('meal_plans', [
            'household_id' => $household->id,
            'title'        => 'Poulet rôti',
            'meal_type'    => 'dinner',
        ]);
    }

    public function test_meal_creation_validates_fields(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/meals', [])->assertSessionHasErrors(['week_start', 'day_of_week', 'meal_type', 'title']);
    }

    public function test_user_can_delete_meal(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $meal = MealPlan::factory()->create([
            'household_id' => $household->id,
        ]);

        $this->delete("/meals/{$meal->id}")->assertRedirect();

        $this->assertDatabaseMissing('meal_plans', ['id' => $meal->id]);
    }

    public function test_user_cannot_delete_meal_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $meal = MealPlan::factory()->create([
            'household_id' => $otherHousehold->id,
        ]);

        $this->delete("/meals/{$meal->id}")->assertStatus(403);
    }
}
