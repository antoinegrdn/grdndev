<?php

namespace Tests\Feature;

use App\Models\ShoppingItem;
use App\Models\ShoppingList;
use Tests\TestCase;

class ShoppingTest extends TestCase
{
    public function test_user_can_add_shopping_item(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/shopping/items', [
            'name'     => 'Lait',
            'quantity' => 2,
            'unit'     => 'L',
        ])->assertRedirect();

        $this->assertDatabaseHas('shopping_items', ['name' => 'Lait']);
    }

    public function test_shopping_item_requires_name(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/shopping/items', [])->assertSessionHasErrors('name');
    }

    public function test_user_can_toggle_shopping_item(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $list = ShoppingList::factory()->create(['household_id' => $household->id]);
        $item = ShoppingItem::factory()->create([
            'shopping_list_id' => $list->id,
            'added_by'         => $user->id,
            'is_checked'       => false,
        ]);

        $this->patch("/shopping/items/{$item->id}/toggle")->assertRedirect();

        $this->assertDatabaseHas('shopping_items', ['id' => $item->id, 'is_checked' => true]);
    }

    public function test_user_can_delete_shopping_item(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $list = ShoppingList::factory()->create(['household_id' => $household->id]);
        $item = ShoppingItem::factory()->create([
            'shopping_list_id' => $list->id,
            'added_by'         => $user->id,
        ]);

        $this->delete("/shopping/items/{$item->id}")->assertRedirect();

        $this->assertDatabaseMissing('shopping_items', ['id' => $item->id]);
    }

    public function test_clear_checked_removes_non_recurring_items(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $list = ShoppingList::factory()->create(['household_id' => $household->id]);
        $checked = ShoppingItem::factory()->create([
            'shopping_list_id' => $list->id,
            'added_by'         => $user->id,
            'is_checked'       => true,
            'is_recurring'     => false,
        ]);
        $recurring = ShoppingItem::factory()->create([
            'shopping_list_id' => $list->id,
            'added_by'         => $user->id,
            'is_checked'       => true,
            'is_recurring'     => true,
        ]);

        $this->post('/shopping/clear')->assertRedirect();

        $this->assertDatabaseMissing('shopping_items', ['id' => $checked->id]);
        $this->assertDatabaseHas('shopping_items', ['id' => $recurring->id, 'is_checked' => false]);
    }

    public function test_reset_unchecks_all_items(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $list = ShoppingList::factory()->create(['household_id' => $household->id]);
        $item = ShoppingItem::factory()->create([
            'shopping_list_id' => $list->id,
            'added_by'         => $user->id,
            'is_checked'       => true,
        ]);

        $this->post('/shopping/reset')->assertRedirect();

        $this->assertDatabaseHas('shopping_items', ['id' => $item->id, 'is_checked' => false]);
    }

    public function test_user_cannot_toggle_item_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $list = ShoppingList::factory()->create(['household_id' => $otherHousehold->id]);
        $item = ShoppingItem::factory()->create([
            'shopping_list_id' => $list->id,
            'added_by'         => $otherUser->id,
        ]);

        $this->patch("/shopping/items/{$item->id}/toggle")->assertStatus(403);
    }
}
