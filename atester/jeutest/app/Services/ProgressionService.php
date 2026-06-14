<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Profession;
use App\Models\Skill;

class ProgressionService
{
    public function addXp(GameCharacter $character, string $professionKey, int $xp): Skill
    {
        if (! app(ProfessionSelectionService::class)->has($character, $professionKey)) {
            $profession = Profession::where('key', $professionKey)->firstOrFail();

            return Skill::firstOrCreate([
                'character_id' => $character->id,
                'profession_id' => $profession->id,
            ]);
        }

        $profession = Profession::where('key', $professionKey)->firstOrFail();
        $skill = Skill::firstOrCreate([
            'character_id' => $character->id,
            'profession_id' => $profession->id,
        ]);

        $skill->xp += $xp;
        $newLevel = min(100, 1 + intdiv($skill->xp, 100));
        $skill->level = max($skill->level, $newLevel);
        $skill->save();

        return $skill;
    }

    public function level(GameCharacter $character, string $professionKey): int
    {
        if (! app(ProfessionSelectionService::class)->has($character, $professionKey)) {
            return 0;
        }

        $profession = Profession::where('key', $professionKey)->first();

        if (! $profession) {
            return 1;
        }

        return (int) Skill::where('character_id', $character->id)
            ->where('profession_id', $profession->id)
            ->value('level') ?: 1;
    }
}
