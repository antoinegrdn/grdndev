<?php

namespace App\Services;

use App\Models\Building;
use App\Models\City;
use App\Models\GameCharacter;
use App\Models\MiningAction;
use App\Models\Recipe;
use App\Models\Territory;
use App\Services\GuildService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BuildingService
{
    public const BUILDING_INTERACTION_RANGE_KM = 0.5;

    public const DEFINITIONS = [
        'campfire' => ['name' => 'Feu de camp', 'category' => 'survie', 'storage' => 0, 'slots' => 0, 'durability' => 30, 'sprite' => 'fire', 'width' => 1, 'height' => 1],
        'chest' => ['name' => 'Coffre', 'category' => 'survie', 'storage' => 80, 'slots' => 12, 'durability' => 60, 'sprite' => 'chest', 'width' => 1, 'height' => 1],
        'tent' => ['name' => 'Tente', 'category' => 'survie', 'storage' => 20, 'slots' => 4, 'durability' => 45, 'sprite' => 'tent', 'width' => 2, 'height' => 2],
        'sawmill' => ['name' => 'Scierie', 'category' => 'production', 'storage' => 140, 'slots' => 16, 'durability' => 120, 'sprite' => 'sawmill', 'width' => 3, 'height' => 3],
        'forge' => ['name' => 'Forge', 'category' => 'production', 'storage' => 160, 'slots' => 18, 'durability' => 160, 'sprite' => 'forge', 'width' => 3, 'height' => 3],
        'quarry' => ['name' => 'Carriere', 'category' => 'production', 'storage' => 160, 'slots' => 18, 'durability' => 150, 'sprite' => 'quarry', 'width' => 4, 'height' => 4],
        'farm' => ['name' => 'Ferme', 'category' => 'production', 'storage' => 160, 'slots' => 18, 'durability' => 120, 'sprite' => 'farm', 'width' => 4, 'height' => 4],
        'house' => ['name' => 'Maison', 'category' => 'ville', 'storage' => 120, 'slots' => 12, 'durability' => 130, 'sprite' => 'house', 'width' => 2, 'height' => 2],
        'town_hall' => ['name' => 'Mairie', 'category' => 'ville', 'storage' => 500, 'slots' => 30, 'durability' => 300, 'sprite' => 'hall', 'width' => 5, 'height' => 5],
        'market' => ['name' => 'Marche', 'category' => 'ville', 'storage' => 250, 'slots' => 24, 'durability' => 160, 'sprite' => 'market', 'width' => 4, 'height' => 4],
        'barracks' => ['name' => 'Caserne', 'category' => 'ville', 'storage' => 220, 'slots' => 20, 'durability' => 220, 'sprite' => 'barracks', 'width' => 4, 'height' => 4],
        'wall' => ['name' => 'Mur', 'category' => 'defense', 'storage' => 0, 'slots' => 0, 'durability' => 260, 'sprite' => 'wall', 'width' => 1, 'height' => 1],
        'guard_tower' => ['name' => 'Tour de garde', 'category' => 'defense', 'storage' => 40, 'slots' => 6, 'durability' => 220, 'sprite' => 'tower', 'width' => 2, 'height' => 2],
        'warehouse' => ['name' => 'Entrepot', 'category' => 'ville', 'storage' => 800, 'slots' => 50, 'durability' => 200, 'sprite' => 'warehouse', 'width' => 4, 'height' => 4],
    ];

    public function build(GameCharacter $character, string $recipeKey, float $x, float $y): Building
    {
        app(MovementService::class)->completeIfArrived($character);
        app(MiningService::class)->completeReadyActions($character);

        if (MiningAction::where('user_id', $character->user_id)->where('completed', false)->exists()) {
            throw new RuntimeException('Vous etes occupe a miner.');
        }
        if (app(GatheringService::class)->activeFor($character)) {
            throw new RuntimeException('Vous etes occupe a recolter.');
        }

        return DB::transaction(function () use ($character, $recipeKey, $x, $y) {
            $recipe = Recipe::with(['ingredients.item'])->where('key', $recipeKey)->firstOrFail();
            $key = $recipe->result_building_key;

            if (! $key || ! isset(self::DEFINITIONS[$key])) {
                throw new RuntimeException('Recette de construction invalide.');
            }

            $definition = self::DEFINITIONS[$key];
            if (! $this->isNearFootprint($character, $x, $y, $definition['width'], $definition['height'])) {
                throw new RuntimeException('Construction trop eloignee.');
            }

            $this->assertBuildableTile($key, $x, $y);

            $inventory = app(InventoryService::class);
            foreach ($recipe->ingredients as $ingredient) {
                if (! $inventory->has($character, $ingredient->item, $ingredient->quantity)) {
                    throw new RuntimeException("Materiau manquant: {$ingredient->item->name}.");
                }
            }

            foreach ($recipe->ingredients as $ingredient) {
                $inventory->remove($character, $ingredient->item, $ingredient->quantity);
            }

            $originX = (int) floor($x);
            $originY = (int) floor($y);
            $city = $this->cityFor($character, $key, $originX, $originY);
            $building = Building::create([
                'owner_id' => $character->user_id,
                'building_type' => $key,
                'city_id' => $city?->id,
                'owner_user_id' => $character->user_id,
                'key' => $key,
                'name' => $definition['name'],
                'category' => $definition['category'],
                'x' => $originX,
                'y' => $originY,
                'world_x' => $originX,
                'world_y' => $originY,
                'rotation' => (abs(crc32("rot:$key:$originX:$originY")) % 628) / 100,
                'size' => match ($key) {
                    'wall' => 0.95,
                    'town_hall' => 1.2,
                    'house', 'forge', 'sawmill', 'warehouse' => 1.05,
                    default => 0.8,
                },
                'width_tiles' => $definition['width'],
                'height_tiles' => $definition['height'],
                'region_id' => app(WorldGeneratorService::class)->regionForPoint($originX, $originY)?->id,
                'quality' => $this->buildingQuality($character, $recipe),
                'storage_capacity' => $definition['storage'],
                'storage_slots' => $definition['slots'],
                'durability' => $definition['durability'],
                'bonuses' => array_merge($recipe->meta['bonuses'] ?? [], ['sprite' => $definition['sprite']]),
            ]);

            app(ProgressionService::class)->addXp($character, 'builder', 35);
            $this->recalculateCity($city ?: $building->city);

            return $building;
        });
    }

    public function assertBuildableTile(string $buildingKey, float $x, float $y): void
    {
        $definition = self::DEFINITIONS[$buildingKey] ?? ['width' => 1, 'height' => 1];
        $originX = (int) floor($x);
        $originY = (int) floor($y);
        $world = app(WorldGeneratorService::class);

        for ($dx = 0; $dx < $definition['width']; $dx++) {
            for ($dy = 0; $dy < $definition['height']; $dy++) {
                $tileX = $originX + $dx;
                $tileY = $originY + $dy;
                $tile = $world->tile($tileX, $tileY);

                if (! $world->isWalkable($tileX + 0.5, $tileY + 0.5) || $tile->terrain === 'mountain') {
                    throw new RuntimeException('Terrain invalide pour construire.');
                }
            }
        }

        if ($this->footprintCollides($originX, $originY, $definition['width'], $definition['height'])) {
            throw new RuntimeException('Un batiment occupe deja cet emplacement.');
        }
    }

    public function nearbyBuildings(GameCharacter $character, float $rangeKm = self::BUILDING_INTERACTION_RANGE_KM): array
    {
        $x = (float) ($character->precise_x ?? $character->x);
        $y = (float) ($character->precise_y ?? $character->y);

        return Building::query()
            ->whereBetween('x', [$x - $rangeKm - 6, $x + $rangeKm + 6])
            ->whereBetween('y', [$y - $rangeKm - 6, $y + $rangeKm + 6])
            ->get()
            ->filter(fn (Building $building) => $this->distanceToBuilding($x, $y, $building) <= $rangeKm)
            ->values()
            ->all();
    }

    public function hasNearbyBuilding(GameCharacter $character, string $buildingKey): bool
    {
        return $this->getNearbyBuilding($character, $buildingKey) !== null;
    }

    public function getNearbyBuilding(GameCharacter $character, string $buildingKey): ?Building
    {
        return collect($this->nearbyBuildings($character))
            ->first(fn (Building $building) => ($building->key ?? $building->building_type) === $buildingKey);
    }

    public function distanceToBuilding(float $x, float $y, Building $building): float
    {
        $left = (float) $building->x;
        $top = (float) $building->y;
        $right = $left + max(1, (int) ($building->width_tiles ?? 1));
        $bottom = $top + max(1, (int) ($building->height_tiles ?? 1));
        $closestX = max($left, min($x, $right));
        $closestY = max($top, min($y, $bottom));

        return hypot($x - $closestX, $y - $closestY);
    }

    public function footprintCollides(int $x, int $y, int $width, int $height, ?int $ignoreBuildingId = null): bool
    {
        return Building::query()
            ->when($ignoreBuildingId, fn ($query) => $query->where('id', '!=', $ignoreBuildingId))
            ->get()
            ->contains(function (Building $building) use ($x, $y, $width, $height) {
                $otherX = (int) floor((float) $building->x);
                $otherY = (int) floor((float) $building->y);
                $otherW = max(1, (int) ($building->width_tiles ?? 1));
                $otherH = max(1, (int) ($building->height_tiles ?? 1));

                return $x < $otherX + $otherW
                    && $x + $width > $otherX
                    && $y < $otherY + $otherH
                    && $y + $height > $otherY;
            });
    }

    private function isNearFootprint(GameCharacter $character, float $x, float $y, int $width, int $height): bool
    {
        $px = (float) ($character->precise_x ?? $character->x);
        $py = (float) ($character->precise_y ?? $character->y);
        $left = (float) floor($x);
        $top = (float) floor($y);
        $right = $left + $width;
        $bottom = $top + $height;
        $closestX = max($left, min($px, $right));
        $closestY = max($top, min($py, $bottom));

        return hypot($px - $closestX, $py - $closestY) <= 1.5;
    }

    private function buildingQuality(GameCharacter $character, Recipe $recipe): int
    {
        $professionKey = $recipe->profession?->key ?? 'builder';
        $level = app(ProgressionService::class)->level($character, $professionKey);

        return max(1, min(100, 30 + $level + random_int(-2, 2)));
    }

    private function cityFor(GameCharacter $character, string $buildingKey, float $x, float $y): ?City
    {
        if ($buildingKey === 'town_hall') {
            $city = City::create([
                'mayor_user_id' => $character->user_id,
                'name' => 'Camp de '.$character->name,
                'center_x' => $x,
                'center_y' => $y,
                'territory_radius' => 4,
                'permissions' => ['build' => ['mayor'], 'taxes' => ['mayor']],
            ]);

            $character->forceFill(['city_id' => $city->id])->save();
            $this->claimTerritory($city);
            app(GuildService::class)->createForCity($city, $character);

            return $city;
        }

        return City::query()
            ->whereRaw('ABS(center_x - ?) + ABS(center_y - ?) <= territory_radius', [$x, $y])
            ->orderByRaw('ABS(center_x - ?) + ABS(center_y - ?)', [$x, $y])
            ->first();
    }

    public function recalculateCity(?City $city): void
    {
        if (! $city) {
            return;
        }

        $buildings = $city->buildings()->count();
        $storage = $city->buildings()->sum('storage_capacity');
        $defense = $city->buildings()->whereIn('key', ['wall', 'guard_tower', 'barracks'])->sum('durability');
        $population = $city->buildings()->where('key', 'house')->count() * 4 + 1;

        $level = match (true) {
            $buildings >= 35 && $population >= 60 && $storage >= 5000 && $defense >= 1800 => 'Cite',
            $buildings >= 20 && $population >= 32 && $storage >= 2500 => 'Ville',
            $buildings >= 10 && $population >= 12 => 'Village',
            $buildings >= 4 => 'Hameau',
            default => 'Camp',
        };

        $city->forceFill([
            'level' => $level,
            'stats' => compact('buildings', 'storage', 'defense', 'population'),
        ])->save();
    }

    private function claimTerritory(City $city): void
    {
        for ($x = $city->center_x - $city->territory_radius; $x <= $city->center_x + $city->territory_radius; $x++) {
            for ($y = $city->center_y - $city->territory_radius; $y <= $city->center_y + $city->territory_radius; $y++) {
                if (abs($x - $city->center_x) + abs($y - $city->center_y) <= $city->territory_radius) {
                    Territory::firstOrCreate(['x' => $x, 'y' => $y], ['city_id' => $city->id, 'claim_type' => 'city']);
                }
            }
        }
    }
}
