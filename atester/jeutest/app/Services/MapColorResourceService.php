<?php

namespace App\Services;

use App\Models\MapTile;
use App\Models\Resource;
use App\Support\WorldScale;
use App\Services\GatheringService;

class MapColorResourceService
{
    private const COMMON_GATHERABLE_RESOURCES = [];

    private const BIOMES = [
        'water'        => ['label' => 'EAU',         'quality' => [1,  20], 'resources' => ['RES-013']],
        'forest'       => ['label' => 'FORET',       'quality' => [5,  35], 'resources' => ['RES-006', 'RES-037', 'RES-007', 'RES-008', 'RES-009', 'RES-010', 'RES-020', 'RES-022']],
        'dense_forest' => ['label' => 'FORET DENSE', 'quality' => [15, 45], 'resources' => ['RES-006', 'RES-037', 'RES-007', 'RES-008', 'RES-009', 'RES-010', 'RES-022']],
        'plain'        => ['label' => 'PRAIRIE',     'quality' => [5,  35], 'resources' => ['RES-037', 'RES-017', 'RES-014', 'RES-020', 'RES-021']],
        'mountain'     => ['label' => 'MONTAGNE',    'quality' => [10, 45], 'resources' => ['RES-001', 'RES-002', 'RES-003', 'RES-004', 'RES-005', 'RES-036', 'RES-040']],
        'sand'         => ['label' => 'SABLE',       'quality' => [5,  35], 'resources' => ['RES-037']],
        'clay'         => ['label' => 'ARGILE',      'quality' => [5,  35], 'resources' => ['RES-037']],
    ];

    private const BIOME_COLORS = [
        'forest' => [184, 218, 104],
        'sand' => [242, 222, 150],
        'plain' => [255, 241, 86],
        'dense_forest' => [52, 211, 94],
        'mountain' => [166, 166, 166],
        'clay' => [151, 126, 84],
    ];

    /** @var array<string, array{image:\GdImage,width:int,height:int}|false> */
    private static array $cache = [];

    /**
     * @return array{key:string,label:string}
     */
    public function biomeFor(float $x, float $y, ?MapTile $tile = null): array
    {
        $rgb = $this->rgbAt($x, $y);
        $key = $rgb ? $this->biomeKeyFromRgb($rgb) : $this->fallbackBiomeKey($tile);

        return ['key' => $key, 'label' => self::BIOMES[$key]['label']];
    }

    /**
     * @return array<int, string>
     */
    public function resourceKeysFor(float $x, float $y, ?MapTile $tile = null): array
    {
        $biome = $this->biomeFor($x, $y, $tile);

        return $this->resourceKeysForBiome($biome['key']);
    }

    /**
     * @return array<int, array{key:string,name:string,biome:string,biome_label:string,quality:int}>
     */
    public function resourcesAt(float $x, float $y, ?MapTile $tile = null): array
    {
        $tile ??= app(WorldGeneratorService::class)->tile((int) floor($x), (int) floor($y));
        $biome = $this->biomeFor($x, $y, $tile);
        $keys = $this->resourceKeysForBiome($biome['key']);

        $resources = Resource::query()->whereIn('key', $keys)->get()->keyBy('key');

        return collect($keys)
            ->map(function (string $key) use ($resources, $tile, $biome) {
                $resource = $resources->get($key);
                if (! $resource) {
                    return null;
                }

                return [
                    'key'           => $resource->key,
                    'name'          => $resource->name,
                    'biome'         => $biome['key'],
                    'biome_label'   => $biome['label'],
                    'quality'       => $this->qualityForBiome($tile, $key, $biome['key']),
                    'profession_key' => GatheringService::PROFESSION_BY_RESOURCE[$key] ?? null,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{key:string,name:string,biome:string,biome_label:string,quality:int}>
     */
    public function resourcesForTile(MapTile $tile): array
    {
        return $this->resourcesAt($tile->x + 0.5, $tile->y + 0.5, $tile);
    }

    public function qualityFor(MapTile $tile, string $resourceKey): int
    {
        $biome = $this->biomeFor($tile->x + 0.5, $tile->y + 0.5, $tile);

        return $this->qualityForBiome($tile, $resourceKey, $biome['key']);
    }

    private function qualityForBiome(MapTile $tile, string $resourceKey, string $biomeKey): int
    {
        [$min, $max] = self::BIOMES[$biomeKey]['quality'];
        $roll = abs(crc32("quality:{$tile->x}:{$tile->y}:{$resourceKey}:{$biomeKey}")) % (($max - $min) + 1);

        return max(1, min(100, $min + $roll));
    }

    /**
     * @return array<int, string>
     */
    private function resourceKeysForBiome(string $biomeKey): array
    {
        return array_values(array_unique([
            ...self::BIOMES[$biomeKey]['resources'],
            ...self::COMMON_GATHERABLE_RESOURCES,
        ]));
    }

    /**
     * @param array{0:int,1:int,2:int} $rgb
     */
    private function biomeKeyFromRgb(array $rgb): string
    {
        [$r, $g, $b] = $rgb;

        if ($b > $g + 12 && $b > $r + 20) {
            return 'water';
        }

        $bestBiome = 'plain';
        $bestDistance = PHP_INT_MAX;

        foreach (self::BIOME_COLORS as $biome => $color) {
            $distance = (($r - $color[0]) ** 2) + (($g - $color[1]) ** 2) + (($b - $color[2]) ** 2);
            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $bestBiome = $biome;
            }
        }

        return $bestBiome;
    }

    /**
     * @return array{0:int,1:int,2:int}|null
     */
    private function rgbAt(float $x, float $y): ?array
    {
        [$gridX, $gridY] = $this->chunkGridFor($x, $y);
        if ($gridX < 0 || $gridX > 25 || $gridY < 0 || $gridY > 25) {
            return null;
        }

        $chunk = chr(ord('A') + $gridY).($gridX + 1).'.png';
        $entry = $this->loadChunk($chunk);
        if ($entry === false) {
            return null;
        }

        $localX = $x - ($gridX * WorldScale::KM_PER_CHUNK_X);
        $localY = $y - ($gridY * WorldScale::KM_PER_CHUNK_Y);
        $pixelX = max(0, min($entry['width'] - 1, (int) floor(($localX / WorldScale::KM_PER_CHUNK_X) * $entry['width'])));
        $pixelY = max(0, min($entry['height'] - 1, (int) floor(($localY / WorldScale::KM_PER_CHUNK_Y) * $entry['height'])));
        $rgb = imagecolorat($entry['image'], $pixelX, $pixelY);

        return [($rgb >> 16) & 0xFF, ($rgb >> 8) & 0xFF, $rgb & 0xFF];
    }

    /**
     * @return array{0:int,1:int}
     */
    private function chunkGridFor(float $x, float $y): array
    {
        return [
            (int) floor($x / WorldScale::KM_PER_CHUNK_X),
            (int) floor($y / WorldScale::KM_PER_CHUNK_Y),
        ];
    }

    private function fallbackBiomeKey(?MapTile $tile): string
    {
        if (! $tile) {
            return 'plain';
        }

        return match ($tile->terrain) {
            'forest' => 'forest',
            'swamp' => 'clay',
            'coast' => 'sand',
            'mountain', 'steep_mountain', 'hill' => 'mountain',
            default => 'plain',
        };
    }

    /**
     * @return array{image:\GdImage,width:int,height:int}|false
     */
    private function loadChunk(string $chunk): array|false
    {
        if (array_key_exists($chunk, self::$cache)) {
            return self::$cache[$chunk];
        }

        $path = public_path("assets/maps/chunks/{$chunk}");
        if (! is_file($path)) {
            return self::$cache[$chunk] = false;
        }

        $image = @imagecreatefrompng($path);
        if (! $image) {
            return self::$cache[$chunk] = false;
        }

        return self::$cache[$chunk] = [
            'image' => $image,
            'width' => imagesx($image),
            'height' => imagesy($image),
        ];
    }
}
