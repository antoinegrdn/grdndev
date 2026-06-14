<?php

namespace App\Services;

use App\Models\MapTile;
use App\Models\MapRegion;
use App\Models\Node;
use App\Models\ResourceNode;
use App\Models\Resource;

class WorldGeneratorService
{
    private const TERRAINS = [
        'forest' => ['difficulty' => 3, 'resources' => ['wood', 'branches', 'plant_fibers', 'herbs']],
        'plain' => ['difficulty' => 1, 'resources' => ['plant_fibers', 'wheat', 'vegetables']],
        'hill' => ['difficulty' => 3, 'resources' => ['stone', 'branches', 'herbs']],
        'coast' => ['difficulty' => 2, 'resources' => ['water', 'sand', 'plant_fibers']],
        'mountain' => ['difficulty' => 5, 'resources' => ['stone', 'copper', 'iron', 'coal', 'silver', 'gold']],
        'steep_mountain' => ['difficulty' => 8, 'resources' => ['stone', 'iron', 'coal']],
        'river' => ['difficulty' => 2, 'resources' => ['water', 'sand']],
        'deep_river' => ['difficulty' => 5, 'resources' => ['water']],
        'lake' => ['difficulty' => 2, 'resources' => ['water']],
        'sea' => ['difficulty' => 5, 'resources' => ['water']],
        'ocean' => ['difficulty' => 7, 'resources' => ['water']],
        'swamp' => ['difficulty' => 4, 'resources' => ['clay', 'herbs', 'plant_fibers']],
    ];

    private const BLOCKED_TERRAINS = ['lake', 'river', 'ocean', 'sea', 'deep_river', 'cliff', 'steep_mountain'];

    public function ensureChunk(int $centerX, int $centerY, int $radius = 12): void
    {
        for ($x = $centerX - $radius; $x <= $centerX + $radius; $x++) {
            for ($y = $centerY - $radius; $y <= $centerY + $radius; $y++) {
                $this->tile($x, $y);
            }
        }

        $this->ensureRegionsAround($centerX, $centerY, $radius);
    }

    public function tile(int $x, int $y): MapTile
    {
        return MapTile::firstOrCreate(['x' => $x, 'y' => $y], $this->generateTileData($x, $y));
    }

    private function generateTileData(int $x, int $y): array
    {
        $noise = abs(crc32("terrain:$x:$y")) % 100;
        $terrain = match (true) {
            $this->riverBand($x, $y) => $this->deepRiverBand($x, $y) ? 'deep_river' : 'river',
            $noise < 5 && ($x < -8 || $y < -8) => 'sea',
            $noise < 12 => 'lake',
            $noise < 28 => 'forest',
            $noise < 35 => 'mountain',
            $noise < 43 => 'steep_mountain',
            $noise < 55 => 'swamp',
            $noise < 62 => 'hill',
            default => 'plain',
        };

        $quality = 20 + (abs(crc32("quality:$x:$y")) % 61);

        return [
            'terrain' => $terrain,
            'resource_quality' => $quality,
            'difficulty' => self::TERRAINS[$terrain]['difficulty'],
            'resources' => self::TERRAINS[$terrain]['resources'],
            'has_road' => ($x === 0 || $y === 0) && $this->terrainIsWalkable($terrain),
        ];
    }

    public function isWalkable(int|float $x, int|float $y): bool
    {
        $tile = $this->tile((int) floor($x), (int) floor($y));

        return $this->terrainIsWalkable($tile->terrain)
            && ! app(CollisionMapService::class)->isBlocked((float) $x, (float) $y);
    }

    public function terrainIsWalkable(string $terrain): bool
    {
        return ! in_array($terrain, self::BLOCKED_TERRAINS, true);
    }

    public function movementCost(int $x, int $y): float
    {
        $tile = $this->tile($x, $y);

        if ($tile->has_road) {
            return 0.65;
        }

        return match ($tile->terrain) {
            'plain' => 1.0,
            'forest' => 1.4,
            'swamp' => 1.9,
            'hill' => 1.35,
            'coast' => 1.15,
            'mountain' => 2.4,
            default => 1.2,
        };
    }

    public function ensureNodesFor(MapTile $tile): void
    {
        if ($tile->nodes()->exists()) {
            return;
        }

        if (! $this->isWalkable($tile->x + 0.5, $tile->y + 0.5)) {
            return;
        }

        foreach (($tile->resources ?? []) as $resourceKey) {
            $resource = Resource::where('key', $resourceKey)->first();
            if (! $resource) {
                continue;
            }

            Node::create([
                'map_tile_id' => $tile->id,
                'resource_id' => $resource->id,
                'type' => $resource->category,
                'quantity' => 60 + (abs(crc32("node:{$tile->x}:{$tile->y}:$resourceKey")) % 140),
                'quality' => max(1, min(100, $tile->resource_quality + ((abs(crc32("nq:$resourceKey:{$tile->id}")) % 7) - 3))),
            ]);
        }
    }

    public function ensureMiningNodesFor(MapTile $tile): void
    {
        if ($tile->resourceNodes()->exists() || ! $this->isMineableBiome($tile->terrain)) {
            return;
        }

        $profile = $this->geologyProfile($tile);
        foreach ($profile['resources'] as $resourceType => $weight) {
            ResourceNode::create([
                'tile_id' => $tile->id,
                'region_id' => $this->regionForPoint($tile->x + 0.5, $tile->y + 0.5)?->id,
                'type' => $resourceType,
                'x' => $tile->x + 0.25 + ((abs(crc32("rx:{$tile->x}:{$tile->y}:$resourceType")) % 50) / 100),
                'y' => $tile->y + 0.25 + ((abs(crc32("ry:{$tile->x}:{$tile->y}:$resourceType")) % 50) / 100),
                'radius' => 0.32 + ((abs(crc32("rr:{$tile->x}:{$tile->y}:$resourceType")) % 28) / 100),
                'biome' => $tile->terrain,
                'profile' => $profile['name'],
                'resource_type' => $resourceType,
                'quality' => max(1, min(100, $tile->resource_quality + $this->stableVariation("mq:{$tile->x}:{$tile->y}:$resourceType", 8))),
                'reserve_total' => $this->reserveFor($tile, $resourceType, $weight),
                'reserve_remaining' => $this->reserveFor($tile, $resourceType, $weight),
                'regen_rate' => $this->regenRateFor($resourceType),
                'rarity' => max(1, (int) ceil(100 / max(1, $weight))),
                'last_regenerated_at' => now(),
            ]);
        }
    }

    public function ensureRegionsAround(int $centerX, int $centerY, int $radius = 12): void
    {
        $sector = 5;
        $minX = intdiv($centerX - $radius, $sector) - 1;
        $maxX = intdiv($centerX + $radius, $sector) + 1;
        $minY = intdiv($centerY - $radius, $sector) - 1;
        $maxY = intdiv($centerY + $radius, $sector) + 1;

        for ($sx = $minX; $sx <= $maxX; $sx++) {
            for ($sy = $minY; $sy <= $maxY; $sy++) {
                $this->region($sx, $sy, $sector);
            }
        }
    }

    public function region(int $sectorX, int $sectorY, int $sector = 5): MapRegion
    {
        $originX = $sectorX * $sector;
        $originY = $sectorY * $sector;
        $centerTile = $this->tile($originX + intdiv($sector, 2), $originY + intdiv($sector, 2));
        $name = $this->regionName($sectorX, $sectorY, $centerTile->terrain);

        return MapRegion::firstOrCreate(
            ['name' => $name],
            [
                'polygon' => $this->organicPolygon($originX, $originY, $sectorX, $sectorY, $sector),
                'biome' => $centerTile->terrain,
                'quality_modifier' => (int) $centerTile->resource_quality - 50,
            ]
        );
    }

    public function regionsNear(int $centerX, int $centerY, int $radius = 12)
    {
        $this->ensureRegionsAround($centerX, $centerY, $radius);

        return MapRegion::query()
            ->where('polygon', '!=', null)
            ->get()
            ->filter(function (MapRegion $region) use ($centerX, $centerY, $radius) {
                $xs = collect($region->polygon)->pluck('x');
                $ys = collect($region->polygon)->pluck('y');

                return $xs->max() >= $centerX - $radius
                    && $xs->min() <= $centerX + $radius
                    && $ys->max() >= $centerY - $radius
                    && $ys->min() <= $centerY + $radius;
            })
            ->values();
    }

    public function regionForPoint(float $x, float $y): ?MapRegion
    {
        $sector = 5;

        return $this->region((int) floor($x / $sector), (int) floor($y / $sector), $sector);
    }

    private function organicPolygon(int $originX, int $originY, int $sectorX, int $sectorY, int $sector): array
    {
        $points = [];
        $corners = [
            [$originX, $originY],
            [$originX + $sector, $originY],
            [$originX + $sector, $originY + $sector],
            [$originX, $originY + $sector],
        ];

        foreach ($corners as $i => [$x, $y]) {
            $points[] = [
                'x' => $x + $this->stableVariation("region-x:$sectorX:$sectorY:$i", 7) / 10,
                'y' => $y + $this->stableVariation("region-y:$sectorX:$sectorY:$i", 7) / 10,
            ];
        }

        return $points;
    }

    private function regionName(int $sectorX, int $sectorY, string $biome): string
    {
        $prefix = match ($biome) {
            'mountain' => 'Monts',
            'forest' => 'Bois',
            'river' => 'Vallee',
            'lake' => 'Lac',
            'swamp' => 'Marais',
            default => 'Plaine',
        };
        $roots = ['Brumefer', 'Hautval', 'Sombrepin', 'Clairelande', 'Rochebrune', 'Vertecombe'];
        $root = $roots[abs(crc32("region-name:$sectorX:$sectorY")) % count($roots)];

        return "$prefix de $root $sectorX:$sectorY";
    }

    public function geologyProfile(MapTile $tile): array
    {
        $roll = abs(crc32("geology:{$tile->x}:{$tile->y}:{$tile->terrain}")) % 100;

        return match ($tile->terrain) {
            'mountain' => $roll < 45
                ? ['name' => 'Montagne ferreuse', 'resources' => ['stone' => 50, 'iron' => 35, 'coal' => 10, 'silver' => 5]]
                : ($roll < 75
                    ? ['name' => 'Mine cuivre', 'resources' => ['stone' => 70, 'copper' => 25, 'iron' => 5]]
                    : ['name' => 'Veine precieuse', 'resources' => ['stone' => 70, 'coal' => 12, 'silver' => 10, 'gold' => 8]]),
            'swamp' => ['name' => 'Colline argileuse', 'resources' => ['stone' => 65, 'clay' => 25, 'copper' => 10]],
            'hill' => $roll < 55
                ? ['name' => 'Colline rocheuse', 'resources' => ['stone' => 80, 'clay' => 10, 'copper' => 10]]
                : ['name' => 'Affleurement de charbon', 'resources' => ['stone' => 75, 'coal' => 15, 'iron' => 10]],
            'plain' => $roll < 22
                ? ['name' => 'Colline rocheuse', 'resources' => ['stone' => 80, 'clay' => 10, 'copper' => 10]]
                : ['name' => 'Sol meuble', 'resources' => []],
            'forest' => $roll < 18
                ? ['name' => 'Affleurement forestier', 'resources' => ['stone' => 85, 'clay' => 10, 'coal' => 5]]
                : ['name' => 'Sol forestier', 'resources' => []],
            'river' => ['name' => 'Lit pierreux', 'resources' => ['stone' => 75, 'sand' => 20, 'clay' => 5]],
            default => ['name' => 'Aucun gisement', 'resources' => []],
        };
    }

    private function isMineableBiome(string $terrain): bool
    {
        return in_array($terrain, ['mountain', 'hill', 'swamp', 'plain', 'forest'], true);
    }

    private function reserveFor(MapTile $tile, string $resourceType, int $weight): int
    {
        $base = match ($resourceType) {
            'gold' => 1200,
            'silver' => 2600,
            'iron' => 9000,
            'copper' => 7000,
            'coal' => 6500,
            'clay', 'sand' => 12000,
            default => 18000,
        };

        return (int) round($base * (0.65 + ($weight / 100)) + (abs(crc32("reserve:{$tile->x}:{$tile->y}:$resourceType")) % 900));
    }

    private function regenRateFor(string $resourceType): float
    {
        return match ($resourceType) {
            'gold' => 0.015,
            'silver' => 0.025,
            'iron', 'copper' => 0.08,
            'coal' => 0.1,
            default => 0.18,
        };
    }

    private function stableVariation(string $seed, int $span): int
    {
        return (abs(crc32($seed)) % ($span * 2 + 1)) - $span;
    }

    private function riverBand(int $x, int $y): bool
    {
        return abs(($y - (int) round(sin($x / 5) * 6))) <= 1;
    }

    private function deepRiverBand(int $x, int $y): bool
    {
        return abs(($y - (int) round(sin($x / 5) * 6))) === 0;
    }
}
