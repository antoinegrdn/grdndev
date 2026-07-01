<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    public function test_user_can_create_inventory_item(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/inventory', [
            'name'     => 'Paracétamol',
            'category' => 'pharmacie',
        ])->assertRedirect();

        $this->assertDatabaseHas('inventory_items', [
            'household_id' => $household->id,
            'name'         => 'Paracétamol',
            'category'     => 'pharmacie',
        ]);
    }

    public function test_inventory_creation_requires_name_and_category(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/inventory', [])->assertSessionHasErrors(['name', 'category']);
    }

    public function test_user_can_update_inventory_item(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $item = InventoryItem::factory()->create([
            'household_id' => $household->id,
        ]);

        $this->put("/inventory/{$item->id}", [
            'name'     => 'Ibuprofène',
            'category' => 'pharmacie',
        ])->assertRedirect();

        $this->assertDatabaseHas('inventory_items', [
            'id'   => $item->id,
            'name' => 'Ibuprofène',
        ]);
    }

    public function test_user_can_delete_inventory_item(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $item = InventoryItem::factory()->create([
            'household_id' => $household->id,
        ]);

        $this->delete("/inventory/{$item->id}")->assertRedirect();

        $this->assertDatabaseMissing('inventory_items', ['id' => $item->id]);
    }

    public function test_user_cannot_update_item_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $item = InventoryItem::factory()->create([
            'household_id' => $otherHousehold->id,
        ]);

        $this->put("/inventory/{$item->id}", [
            'name'     => 'Hack',
            'category' => 'pharmacie',
        ])->assertStatus(403);
    }

    public function test_user_cannot_delete_item_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $item = InventoryItem::factory()->create([
            'household_id' => $otherHousehold->id,
        ]);

        $this->delete("/inventory/{$item->id}")->assertStatus(403);
    }
}
