<?php

namespace Tests\Feature;

use App\Models\Expense;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    public function test_user_can_create_expense(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/expenses', [
            'title'      => 'Courses Leclerc',
            'amount'     => '85.50',
            'category'   => 'courses',
            'date'       => '2024-06-01',
            'paid_by'    => $user->id,
            'split_type' => 'equal',
        ])->assertRedirect();

        $this->assertDatabaseHas('expenses', [
            'household_id' => $household->id,
            'title'        => 'Courses Leclerc',
            'amount'       => '85.50',
        ]);
    }

    public function test_expense_creation_requires_mandatory_fields(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/expenses', [])->assertSessionHasErrors(['title', 'amount', 'category', 'date', 'paid_by', 'split_type']);
    }

    public function test_expense_requires_valid_category(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/expenses', [
            'title'      => 'Test',
            'amount'     => '10.00',
            'category'   => 'invalid_category',
            'date'       => '2024-06-01',
            'paid_by'    => $user->id,
            'split_type' => 'equal',
        ])->assertSessionHasErrors('category');
    }

    public function test_user_can_delete_own_expense(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $expense = Expense::factory()->create([
            'household_id' => $household->id,
            'paid_by'      => $user->id,
        ]);

        $this->delete("/expenses/{$expense->id}")->assertRedirect();

        $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
    }

    public function test_user_cannot_delete_expense_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $expense = Expense::factory()->create([
            'household_id' => $otherHousehold->id,
            'paid_by'      => $otherUser->id,
        ]);

        $this->delete("/expenses/{$expense->id}")->assertStatus(403);
    }
}
