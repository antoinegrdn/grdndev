<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Inventory;
use App\Models\Prisoner;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PrisonerService
{
    public function checkAndAutoRelease(GameCharacter $character): void
    {
        Prisoner::where('character_id', $character->id)
            ->where('is_released', false)
            ->where('release_at', '<=', now())
            ->update(['is_released' => true]);
    }

    public function isPrisoner(GameCharacter $character): ?Prisoner
    {
        $this->checkAndAutoRelease($character);
        return Prisoner::where('character_id', $character->id)
            ->where('is_released', false)
            ->with('captor')
            ->first();
    }

    public function myPrisoners(GameCharacter $captor): \Illuminate\Database\Eloquent\Collection
    {
        return Prisoner::where('captor_character_id', $captor->id)
            ->where('is_released', false)
            ->with('character')
            ->get();
    }

    public function release(GameCharacter $captor, Prisoner $prisoner): void
    {
        if ((int) $prisoner->captor_character_id !== (int) $captor->id) {
            throw new RuntimeException('Vous n\'avez pas capturé ce prisonnier.');
        }
        $prisoner->forceFill(['is_released' => true])->save();
    }

    public function lootEquipment(GameCharacter $captor, Prisoner $prisoner): array
    {
        if ((int) $prisoner->captor_character_id !== (int) $captor->id) {
            throw new RuntimeException('Vous n\'avez pas capturé ce prisonnier.');
        }
        if ($prisoner->equipment_looted) {
            throw new RuntimeException('L\'équipement a déjà été pillé.');
        }
        if ($prisoner->is_released) {
            throw new RuntimeException('Ce prisonnier a déjà été libéré.');
        }

        return DB::transaction(function () use ($captor, $prisoner) {
            $target = $prisoner->character;
            $looted = [];

            $equipmentTypes = ['weapon', 'armor', 'tool', 'helmet', 'boots', 'gloves'];
            $stacks = $target->inventory()
                ->whereHas('item', fn ($q) => $q->whereIn('type', $equipmentTypes))
                ->with('item')
                ->get();

            $inventoryService = app(InventoryService::class);
            foreach ($stacks as $stack) {
                $inventoryService->add($captor, $stack->item, $stack->quantity, $stack->durability);
                $stack->delete();
                $looted[] = "{$stack->item->name} ×{$stack->quantity}";
            }

            $prisoner->forceFill(['equipment_looted' => true])->save();
            return $looted;
        });
    }

    public function prisonerStatusPayload(GameCharacter $character): array
    {
        $this->checkAndAutoRelease($character);
        $asPrisoner  = $this->isPrisoner($character);
        $myPrisoners = $this->myPrisoners($character);

        return [
            'is_prisoner'  => $asPrisoner !== null,
            'prisoner_info'=> $asPrisoner ? [
                'captor_name' => $asPrisoner->captor?->name,
                'release_at'  => $asPrisoner->release_at?->toISOString(),
                'seconds_left'=> max(0, now()->diffInSeconds($asPrisoner->release_at, false)),
            ] : null,
            'my_prisoners' => $myPrisoners->map(fn ($p) => [
                'id'               => $p->id,
                'character_name'   => $p->character?->name,
                'release_at'       => $p->release_at?->toISOString(),
                'equipment_looted' => $p->equipment_looted,
            ])->values(),
        ];
    }
}
