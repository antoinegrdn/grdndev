<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Item;
use App\Models\Profession;
use App\Models\Skill;
use RuntimeException;

class ProfessionSelectionService
{
    public const MAX_SELECTED = 3;

    public const SELECTABLE_KEYS = [
        'miner', 'lumberjack', 'hunter', 'fisher', 'herbalist',
        'blacksmith', 'carpenter', 'stonemason', 'tanner', 'alchemist',
        'builder', 'mason', 'architect',
        'farmer', 'breeder', 'cook',
    ];

    public function select(GameCharacter $character, array $keys): void
    {
        $keys = array_values(array_unique($keys));

        if (count($keys) !== self::MAX_SELECTED) {
            throw new RuntimeException('Vous devez selectionner exactement 3 metiers.');
        }

        $invalid = array_diff($keys, self::SELECTABLE_KEYS);
        if ($invalid !== []) {
            throw new RuntimeException('Metier invalide.');
        }

        if ($this->isLocked($character)) {
            throw new RuntimeException('Vos metiers sont deja verrouilles.');
        }

        $professions = Profession::whereIn('key', $keys)->get();
        foreach ($professions as $profession) {
            Skill::firstOrCreate([
                'character_id' => $character->id,
                'profession_id' => $profession->id,
            ])->forceFill(['selected_at' => now()])->save();
        }

        // Plan de champs offert au fermier à la sélection
        if (in_array('farmer', $keys, true)) {
            $planChamps = Item::where('key', 'PLA-111')->first();
            if ($planChamps) {
                app(InventoryService::class)->add($character, $planChamps, 1);
            }
        }
    }

    public function isLocked(GameCharacter $character): bool
    {
        return $this->selectedKeys($character)->count() >= self::MAX_SELECTED;
    }

    public function selectedKeys(GameCharacter $character)
    {
        return Skill::query()
            ->where('character_id', $character->id)
            ->whereNotNull('selected_at')
            ->whereHas('profession', fn ($query) => $query->whereIn('key', self::SELECTABLE_KEYS))
            ->with('profession')
            ->get()
            ->map(fn (Skill $skill) => $skill->profession->key)
            ->values();
    }

    public function has(GameCharacter $character, string $professionKey): bool
    {
        if (! in_array($professionKey, self::SELECTABLE_KEYS, true)) {
            return false;
        }

        return Skill::query()
            ->where('character_id', $character->id)
            ->whereNotNull('selected_at')
            ->whereHas('profession', fn ($query) => $query->where('key', $professionKey))
            ->exists();
    }
}
