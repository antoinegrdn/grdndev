<?php

namespace App\Services;

use App\Models\StockLevel;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function move(int $warehouseId, int $itemId, string $type, float $qty, int $userId, ?string $note = null): StockMovement
    {
        if ($qty <= 0) {
            throw ValidationException::withMessages(['quantity' => 'La quantité doit être > 0']);
        }

        if (!in_array($type, ['IN','OUT','ADJUST'], true)) {
            throw ValidationException::withMessages(['type' => 'Type invalide']);
        }

        return DB::transaction(function () use ($warehouseId, $itemId, $type, $qty, $userId, $note) {

            /** @var StockLevel $level */
            $level = StockLevel::where('warehouse_id', $warehouseId)
                ->where('item_id', $itemId)
                ->lockForUpdate()
                ->first();

            if (!$level) {
                $level = StockLevel::create([
                    'warehouse_id' => $warehouseId,
                    'item_id' => $itemId,
                    'quantity' => 0,
                ]);
                // lock again
                $level = StockLevel::whereKey($level->id)->lockForUpdate()->first();
            }

            $before = (float)$level->quantity;
            $after = $before;

            if ($type === 'IN') $after = $before + $qty;
            if ($type === 'OUT') $after = $before - $qty;
            if ($type === 'ADJUST') $after = $qty; // ici qty = nouvelle valeur

            if ($after < 0) {
                throw ValidationException::withMessages(['quantity' => 'Stock insuffisant']);
            }

            $level->quantity = $after;
            $level->save();

            return StockMovement::create([
                'warehouse_id' => $warehouseId,
                'item_id' => $itemId,
                'user_id' => $userId,
                'type' => $type,
                'quantity' => $qty,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'note' => $note,
            ]);
        });
    }
}
