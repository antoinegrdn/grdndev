<?php

namespace App\Services;

use App\Models\Claim;
use App\Models\GameCharacter;
use App\Models\Item;
use App\Models\Recipe;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ClaimService
{
    private const LEVEL_SIZES = [1 => 5, 2 => 10, 3 => 15, 4 => 20, 5 => 30];

    public function place(GameCharacter $character, float $x, float $y): Claim
    {
        app(MovementService::class)->completeIfArrived($character);

        if (Claim::where('owner_id', $character->user_id)->exists()) {
            throw new RuntimeException('Vous possedez deja un claim.');
        }

        $originX = (int) floor($x);
        $originY = (int) floor($y);
        $size = self::LEVEL_SIZES[1];
        $collisions = app(CollisionMapService::class);
        $mapResources = app(MapColorResourceService::class);
        $playerX = (float) ($character->precise_x ?? $character->x);
        $playerY = (float) ($character->precise_y ?? $character->y);

        if ($playerX < $originX || $playerX >= $originX + $size || $playerY < $originY || $playerY >= $originY + $size) {
            throw new RuntimeException('Vous devez etre dans la zone du claim pour le poser.');
        }

        for ($dx = 0; $dx < $size; $dx++) {
            for ($dy = 0; $dy < $size; $dy++) {
                $tileX = $originX + $dx;
                $tileY = $originY + $dy;
                $centerX = $tileX + 0.5;
                $centerY = $tileY + 0.5;
                if ($collisions->isBlocked($centerX, $centerY) || $mapResources->biomeFor($centerX, $centerY)['key'] === 'water') {
                    throw new RuntimeException('Terrain invalide pour poser le claim.');
                }
            }
        }

        $claim = Claim::create([
            'owner_id' => $character->user_id,
            'name' => 'Claim de '.$character->name,
            'level' => 1,
            'x' => $originX,
            'y' => $originY,
            'width_tiles' => $size,
            'height_tiles' => $size,
        ]);

        // Donner le titre de maire au fondateur
        $titreMaire = Item::where('key', 'DOC-099')->first();
        if ($titreMaire) {
            app(InventoryService::class)->add($character, $titreMaire, 1);
        }

        return $claim;
    }

    public function build(GameCharacter $character, Claim $claim, string $recipeKey): Claim
    {
        if ((int) $claim->owner_id !== (int) $character->user_id) {
            throw new RuntimeException('Claim non autorise.');
        }

        return DB::transaction(function () use ($character, $claim, $recipeKey) {
            $recipe = Recipe::with(['ingredients.item'])->where('key', $recipeKey)->where('type', 'building')->firstOrFail();
            $key = $recipe->result_building_key;
            $definition = BuildingService::DEFINITIONS[$key] ?? null;

            if (! $definition) {
                throw new RuntimeException('Batiment invalide.');
            }

            $used = $this->usedArea($claim);
            $area = $definition['width'] * $definition['height'];
            $capacity = $claim->width_tiles * $claim->height_tiles;
            if ($used + $area > $capacity) {
                throw new RuntimeException('Capacite du claim insuffisante.');
            }

            $inventory = app(InventoryService::class);
            foreach ($recipe->ingredients as $ingredient) {
                if (! $inventory->has($character, $ingredient->item, $ingredient->quantity)) {
                    throw new RuntimeException("Ressource manquante: {$ingredient->item->name}.");
                }
            }

            foreach ($recipe->ingredients as $ingredient) {
                $inventory->remove($character, $ingredient->item, $ingredient->quantity);
            }

            $claim->buildings()->create([
                'building_type' => $key,
                'name' => $definition['name'],
                'level' => 1,
                'width_tiles' => $definition['width'],
                'height_tiles' => $definition['height'],
                'durability' => $definition['durability'],
                'max_durability' => $definition['durability'],
                'storage_kg' => $definition['slots'],
            ]);

            return $claim->fresh('buildings');
        });
    }

    public function usedArea(Claim $claim): int
    {
        return (int) $claim->buildings->sum(fn ($building) => $building->width_tiles * $building->height_tiles);
    }

    public function payload(Claim $claim, int $viewerId): array
    {
        $claim->loadMissing(['owner', 'buildings']);
        $capacity = $claim->width_tiles * $claim->height_tiles;
        $used = $this->usedArea($claim);

        return [
            'id' => $claim->id,
            'owned' => (int) $claim->owner_id === $viewerId,
            'owner_id' => $claim->owner_id,
            'owner' => $claim->owner?->name ?? 'Joueur',
            'name' => $claim->name,
            'level' => $claim->level,
            'x' => (float) $claim->x,
            'y' => (float) $claim->y,
            'width_tiles' => $claim->width_tiles,
            'height_tiles' => $claim->height_tiles,
            'used_area' => $used,
            'capacity' => $capacity,
            'buildings' => $claim->buildings->map(fn ($building) => [
                'id' => $building->id,
                'building_type' => $building->building_type,
                'name' => $building->name,
                'level' => $building->level,
                'width_tiles' => $building->width_tiles,
                'height_tiles' => $building->height_tiles,
                'durability' => $building->durability,
                'max_durability' => $building->max_durability,
                'storage_slots' => $building->storage_slots,
            ])->values(),
        ];
    }
}
