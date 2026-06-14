<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Item;
use App\Models\Profession;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use App\Services\LykhanService;

class CharacterService
{
    /**
     * Retourne le personnage du joueur (mort ou vivant).
     * Si le personnage est mort depuis > 72h : il est nettoyé et un nouveau est créé.
     * Si le personnage est mort dans la fenêtre : retourné tel quel (frontend affiche l'écran de mort).
     */
    public function firstOrCreateFor(User $user): GameCharacter
    {
        return DB::transaction(function () use ($user) {
            $existing = GameCharacter::where('user_id', $user->id)->latest('id')->first();

            if ($existing) {
                // Nettoyage : personnage mort hors fenêtre de résurrection → libère le compte
                if ($existing->died_at && $existing->died_at->lt(now()->subHours(DeathService::RESURRECTION_WINDOW_HOURS))) {
                    $existing->forceFill(['user_id' => null])->save();
                    // Tombe dans la création ci-dessous
                } else {
                    // Vivant OU mort dans la fenêtre → retourner tel quel
                    $this->ensureSkills($existing);
                    if (!$existing->died_at) {
                        $this->ensureStarterTools($existing);
                    }
                    return $existing->fresh(['inventory.item', 'skills.profession']);
                }
            }

            [$spawnX, $spawnY] = $this->spawnPoint();
            $character = GameCharacter::firstOrCreate(
                ['user_id' => $user->id],
                ['name' => $user->name, 'x' => $spawnX, 'y' => $spawnY, 'precise_x' => $spawnX, 'precise_y' => $spawnY, 'endurance' => 100, 'health' => 100]
            );

            if ($character->wasRecentlyCreated) {
                $inventory = app(InventoryService::class);
                foreach (['branches' => 6, 'stone' => 5, 'water' => 3, 'plant_fibers' => 4] as $key => $qty) {
                    $item = Item::where('key', $key)->first();
                    if ($item) {
                        $inventory->add($character, $item, $qty, 30, $item->durability);
                    }
                }

                $this->ensureSkills($character);

                // Tirage du gène Lykhan (15% de chance)
                app(LykhanService::class)->rollGeneAtCreation($character);
            }

            $this->ensureSkills($character);
            $this->ensureStarterTools($character);

            return $character->fresh(['inventory.item', 'skills.profession']);
        });
    }

    private function ensureStarterTools(GameCharacter $character): void
    {
        $inventory = app(InventoryService::class);

        foreach (['stone_axe', 'stone_pickaxe', 'stone_shovel'] as $key) {
            $hasTool = $character->inventory()
                ->whereHas('item', fn ($query) => $query->where('key', $key))
                ->exists();

            if ($hasTool) {
                continue;
            }

            $item = Item::where('key', $key)->first();
            if ($item) {
                $inventory->add($character, $item, 1, 30, $item->durability);
            }
        }
    }

    /**
     * @return array{0:float,1:float}
     */
    private function spawnPoint(): array
    {
        $world = app(WorldGeneratorService::class);

        if ($world->isWalkable(50, 50)) {
            return [50.0, 50.0];
        }

        for ($radius = 1; $radius <= 20; $radius++) {
            for ($x = 50 - $radius; $x <= 50 + $radius; $x++) {
                for ($y = 50 - $radius; $y <= 50 + $radius; $y++) {
                    if ($world->isWalkable($x, $y)) {
                        return [(float) $x, (float) $y];
                    }
                }
            }
        }

        return [0.0, 0.0];
    }

    public function ensureSkills(GameCharacter $character): void
    {
        Profession::query()
            ->where('bonuses->visible', true)
            ->orWhereNull('bonuses')
            ->whereIn('key', ProfessionSelectionService::SELECTABLE_KEYS)
            ->get()
            ->each(fn (Profession $profession) => Skill::firstOrCreate([
                'character_id' => $character->id,
                'profession_id' => $profession->id,
            ]));
    }
}
