<?php

namespace App\Services;

use App\Models\CharacterStat;
use App\Models\GameCharacter;
use App\Models\Inventory;
use App\Models\Item;

class InventoryService
{
    public function add(GameCharacter $character, Item $item, int $quantity, int $quality = 1, ?int $durability = null): Inventory
    {
        $character = $character->fresh();
        $over = (float) $character->carry_weight - (float) $character->carry_capacity;
        if ($over > 5) {
            throw new \RuntimeException('Surcharge maximale atteinte (+5 kg). Jetez des objets avant de ramasser.');
        }

        $stack = Inventory::firstOrNew([
            'character_id' => $character->id,
            'item_id' => $item->id,
            'quality' => max(1, min(100, $quality)),
            'durability' => $durability,
        ]);

        $stack->quantity = ($stack->quantity ?? 0) + $quantity;
        $stack->save();
        $this->refreshWeight($character);

        return $stack;
    }

    public function has(GameCharacter $character, Item $item, int $quantity): bool
    {
        return Inventory::where('character_id', $character->id)
            ->where('item_id', $item->id)
            ->sum('quantity') >= $quantity;
    }

    public function remove(GameCharacter $character, Item $item, int $quantity): void
    {
        $remaining = $quantity;
        $stacks = Inventory::where('character_id', $character->id)
            ->where('item_id', $item->id)
            ->orderBy('quality')
            ->lockForUpdate()
            ->get();

        foreach ($stacks as $stack) {
            $take = min($remaining, $stack->quantity);
            $stack->quantity -= $take;
            $remaining -= $take;
            $stack->quantity > 0 ? $stack->save() : $stack->delete();

            if ($remaining <= 0) {
                break;
            }
        }

        $this->refreshWeight($character);
    }

    public function refreshWeight(GameCharacter $character): void
    {
        $weight = Inventory::query()
            ->where('character_id', $character->id)
            ->join('items', 'inventories.item_id', '=', 'items.id')
            ->sum(\Illuminate\Support\Facades\DB::raw('inventories.quantity * items.weight'));

        $force = CharacterStat::where('character_id', $character->id)
            ->where('stat_key', 'force')
            ->value('value') ?? 2;

        $character->forceFill([
            'carry_weight'    => round((float) $weight, 2),
            'carry_capacity'  => 20 + (int) $force,
        ])->save();
    }
}
