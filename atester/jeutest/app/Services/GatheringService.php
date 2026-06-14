<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\MapTile;
use App\Models\MiningAction;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class GatheringService
{
    private const ACTION_SECONDS = 60;

    private const PROFESSION_BY_RESOURCE = [
        'wood' => 'lumberjack',
        'branches' => 'lumberjack',
        'plant_fibers' => 'farmer',
        'herbs' => 'alchemist',
        'stone' => 'miner',
        'copper' => 'miner',
        'iron' => 'miner',
        'sand' => 'mason',
        'clay' => 'mason',
    ];

    private const YIELDS = [
        'wood' => [4, 10],
        'branches' => [3, 8],
        'plant_fibers' => [3, 8],
        'herbs' => [1, 4],
        'stone' => [3, 8],
        'copper' => [1, 4],
        'iron' => [1, 3],
        'sand' => [4, 10],
        'clay' => [3, 8],
    ];

    public function start(GameCharacter $character, string $resourceKey): array
    {
        app(MovementService::class)->completeIfArrived($character);
        app(MiningService::class)->completeReadyActions($character);
        $this->completeReadyActions($character);

        if (MiningAction::where('user_id', $character->user_id)->where('completed', false)->exists()) {
            throw new RuntimeException('Vous etes deja occupe.');
        }

        if ($this->activeFor($character)) {
            throw new RuntimeException('Vous recoltez deja.');
        }

        $x = (float) ($character->precise_x ?? $character->x);
        $y = (float) ($character->precise_y ?? $character->y);
        $tile = app(WorldGeneratorService::class)->tile((int) floor($x), (int) floor($y));
        $mapResources = app(MapColorResourceService::class);
        $available = $mapResources->resourcesAt($x, $y, $tile);
        $resource = collect($available)->firstWhere('key', $resourceKey);

        if (! $resource) {
            throw new RuntimeException('Cette ressource n est pas disponible sur ce terrain.');
        }

        if ($character->endurance < 4) {
            throw new RuntimeException('Endurance insuffisante.');
        }

        $professionKey = $this->professionKeyForResource($resource['key']);
        $level = $professionKey ? app(ProgressionService::class)->level($character, $professionKey) : 0;
        $speedBonus = $level > 0 ? intdiv($level, 15) * 2 : 0;
        $duration = max(20, (int) round(self::ACTION_SECONDS * (100 - min(50, $speedBonus)) / 100));
        $startedAt = now();
        $action = [
            'resource_key' => $resource['key'],
            'resource_name' => $resource['name'],
            'profession_key' => $professionKey,
            'biome' => $resource['biome'],
            'biome_label' => $resource['biome_label'],
            'x' => (int) floor($x),
            'y' => (int) floor($y),
            'started_at' => $startedAt->toISOString(),
            'ends_at' => $startedAt->copy()->addSeconds($duration)->toISOString(),
        ];

        $meta = $character->meta ?? [];
        unset($meta['gathering_result']);
        $meta['gathering_action'] = $action;

        $character->forceFill([
            'meta' => $meta,
            'endurance' => max(0, $character->endurance - 4),
        ])->save();

        return $action;
    }

    public function activeFor(GameCharacter $character): ?array
    {
        $meta = $character->fresh()->meta ?? [];

        return $meta['gathering_action'] ?? null;
    }

    public function completeReadyActions(GameCharacter $character): ?array
    {
        $character = $character->fresh();
        $meta = $character->meta ?? [];
        $action = $meta['gathering_action'] ?? null;

        if (! $action || now()->lt(CarbonImmutable::parse($action['ends_at']))) {
            return null;
        }

        return DB::transaction(function () use ($character, $action, $meta) {
            $tile = app(WorldGeneratorService::class)->tile((int) $action['x'], (int) $action['y']);
            $mapResources = app(MapColorResourceService::class);
            $available = $mapResources->resourceKeysFor($tile->x + 0.5, $tile->y + 0.5, $tile);

            if (! in_array($action['resource_key'], $available, true)) {
                unset($meta['gathering_action']);
                $character->forceFill(['meta' => $meta])->save();

                return null;
            }

            $result = $this->resultFor($character, $tile, $action['resource_key']);
            $item = Item::where('key', $action['resource_key'])->firstOrFail();
            app(InventoryService::class)->add($character, $item, $result['quantity'], $result['quality']);
            $tool = $this->degradeTool($character, $action['resource_key']);
            $professionKey = $this->professionKeyForResource($action['resource_key']);
            $skill = $professionKey
                ? app(ProgressionService::class)->addXp($character, $professionKey, $this->xpFor($action['resource_key'], $result))
                : null;

            unset($meta['gathering_action']);
            $meta['gathering_result'] = [
                'item' => $item->name,
                'resource_type' => $action['resource_key'],
                'quantity' => $result['quantity'],
                'quality' => $result['quality'],
                'tool' => $tool,
                'profession' => $skill?->profession->name,
                'level' => $skill?->level,
            ];
            $character->forceFill(['meta' => $meta])->save();

            return $meta['gathering_result'];
        });
    }

    public function consumeResult(GameCharacter $character): ?array
    {
        $character = $character->fresh();
        $meta = $character->meta ?? [];
        $result = $meta['gathering_result'] ?? null;

        if ($result) {
            unset($meta['gathering_result']);
            $character->forceFill(['meta' => $meta])->save();
        }

        return $result;
    }

    private function resultFor(GameCharacter $character, MapTile $tile, string $resourceKey): array
    {
        [$min, $max] = self::YIELDS[$resourceKey] ?? [1, 4];
        $tool = $this->bestTool($character, $resourceKey);
        $toolBonus = $tool ? (int) $tool->item->efficiency : 0;
        $professionKey = $this->professionKeyForResource($resourceKey);
        $level = $professionKey ? app(ProgressionService::class)->level($character, $professionKey) : 0;
        $quantityBonusPercent = $level > 0 ? intdiv($level, 10) * 3 : 0;
        $qualityBonus = $level > 0 ? intdiv($level, 5) * 2 : 0;
        $quantity = random_int($min, $max) + intdiv($toolBonus, 4);
        $quantity += (int) floor($quantity * $quantityBonusPercent / 100);
        $quality = app(MapColorResourceService::class)->qualityFor($tile, $resourceKey) + random_int(-3, 3) + intdiv($toolBonus, 3) + $qualityBonus;

        return [
            'quantity' => max(1, $quantity),
            'quality' => max(1, min(100, $quality)),
        ];
    }

    private function professionKeyForResource(string $resourceKey): ?string
    {
        return self::PROFESSION_BY_RESOURCE[$resourceKey] ?? null;
    }

    /**
     * @param array{quantity:int,quality:int} $result
     */
    private function xpFor(string $resourceKey, array $result): int
    {
        $base = match ($resourceKey) {
            'wood', 'stone' => 14,
            'copper', 'iron', 'herbs' => 18,
            default => 10,
        };

        return $base + min(10, intdiv($result['quality'], 10)) + min(8, $result['quantity']);
    }

    private function bestTool(GameCharacter $character, string $resourceKey): ?Inventory
    {
        $toolKeys = match ($resourceKey) {
            'wood', 'branches' => ['stone_axe'],
            'stone', 'copper', 'iron' => ['stone_pickaxe'],
            'sand', 'clay' => ['stone_shovel'],
            default => [],
        };

        if ($toolKeys === []) {
            return null;
        }

        return $character->inventory()
            ->whereHas('item', fn ($query) => $query->whereIn('key', $toolKeys))
            ->where(fn ($query) => $query->whereNull('durability')->orWhere('durability', '>', 0))
            ->with('item')
            ->orderByDesc('quality')
            ->first();
    }

    private function degradeTool(GameCharacter $character, string $resourceKey): ?array
    {
        $tool = $this->bestTool($character, $resourceKey);
        if (! $tool || $tool->durability === null) {
            return null;
        }

        $tool->durability = max(0, $tool->durability - 1);
        $tool->save();

        return ['name' => $tool->item->name, 'durability' => $tool->durability];
    }
}
