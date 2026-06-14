<?php

namespace App\Services;

use App\Models\Building;
use App\Models\BuildingInventory;
use App\Models\GameCharacter;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BuildingStorageService
{
    public function summary(Building $building): array
    {
        $building->load(['inventory.item']);

        return [
            'used_slots' => $building->inventory->count(),
            'storage_slots' => $building->storage_slots,
            'items' => $building->inventory->map(fn (BuildingInventory $stack) => [
                'id' => $stack->id,
                'item' => $stack->item->name,
                'key' => $stack->item->key,
                'quantity' => $stack->quantity,
                'quality' => $stack->quality,
                'durability' => $stack->durability,
            ])->values(),
        ];
    }

    public function transferToBuilding(GameCharacter $character, Building $building, int $inventoryId, int $quantity): array
    {
        $this->assertCanUseStorage($character, $building);

        return DB::transaction(function () use ($character, $building, $inventoryId, $quantity) {
            $stack = Inventory::where('character_id', $character->id)->lockForUpdate()->findOrFail($inventoryId);
            $quantity = min($quantity, $stack->quantity);

            if ($quantity <= 0) {
                throw new RuntimeException('Quantite invalide.');
            }

            $target = BuildingInventory::firstOrNew([
                'building_id' => $building->id,
                'item_id' => $stack->item_id,
                'quality' => $stack->quality,
                'durability' => $stack->durability,
            ]);

            if (! $target->exists && $building->inventory()->count() >= $building->storage_slots) {
                throw new RuntimeException('Le stockage est plein.');
            }

            $target->quantity = ($target->quantity ?? 0) + $quantity;
            $target->save();

            $stack->quantity -= $quantity;
            $stack->quantity > 0 ? $stack->save() : $stack->delete();
            app(InventoryService::class)->refreshWeight($character);

            return $this->summary($building->fresh());
        });
    }

    public function transferToCharacter(GameCharacter $character, Building $building, int $buildingInventoryId, int $quantity): array
    {
        $this->assertCanUseStorage($character, $building);

        return DB::transaction(function () use ($character, $building, $buildingInventoryId, $quantity) {
            $stack = BuildingInventory::where('building_id', $building->id)->lockForUpdate()->findOrFail($buildingInventoryId);
            $quantity = min($quantity, $stack->quantity);

            if ($quantity <= 0) {
                throw new RuntimeException('Quantite invalide.');
            }

            app(InventoryService::class)->add($character, $stack->item, $quantity, $stack->quality, $stack->durability);

            $stack->quantity -= $quantity;
            $stack->quantity > 0 ? $stack->save() : $stack->delete();

            return $this->summary($building->fresh());
        });
    }

    public function assertCanUseStorage(GameCharacter $character, Building $building): void
    {
        if ($building->storage_slots <= 0 || $building->storage_capacity <= 0) {
            throw new RuntimeException('Ce batiment ne possede pas de stockage.');
        }

        if ((int) ($building->owner_id ?? $building->owner_user_id) !== (int) $character->user_id) {
            throw new RuntimeException('Vous n etes pas proprietaire de ce batiment.');
        }

        if (abs($character->x - $building->x) + abs($character->y - $building->y) > 1) {
            throw new RuntimeException('Vous devez etre proche du batiment.');
        }
    }
}
