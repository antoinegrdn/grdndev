<?php

namespace Tests\Feature;

use Tests\TestCase;

class BudgetTest extends TestCase
{
    public function test_user_can_upsert_budgets(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/budgets', [
            'budgets' => [
                ['category' => 'courses', 'amount' => 500],
                ['category' => 'loyer',   'amount' => 1200],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('budgets', [
            'household_id' => $household->id,
            'category'     => 'courses',
            'amount'       => 500,
        ]);

        $this->assertDatabaseHas('budgets', [
            'household_id' => $household->id,
            'category'     => 'loyer',
            'amount'       => 1200,
        ]);
    }

    public function test_budget_with_zero_amount_is_deleted(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        // Create an existing budget
        \App\Models\Budget::create([
            'household_id' => $household->id,
            'category'     => 'loisirs',
            'amount'       => 200,
        ]);

        // Submit 0 to delete it
        $this->post('/budgets', [
            'budgets' => [
                ['category' => 'loisirs', 'amount' => 0],
            ],
        ])->assertRedirect();

        $this->assertDatabaseMissing('budgets', [
            'household_id' => $household->id,
            'category'     => 'loisirs',
        ]);
    }

    public function test_budget_upsert_updates_existing(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        \App\Models\Budget::create([
            'household_id' => $household->id,
            'category'     => 'transport',
            'amount'       => 150,
        ]);

        $this->post('/budgets', [
            'budgets' => [
                ['category' => 'transport', 'amount' => 300],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('budgets', [
            'household_id' => $household->id,
            'category'     => 'transport',
            'amount'       => 300,
        ]);

        $this->assertSame(1, \App\Models\Budget::where([
            'household_id' => $household->id,
            'category'     => 'transport',
        ])->count());
    }
}
