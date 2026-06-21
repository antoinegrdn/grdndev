<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\MapTile;
use App\Models\MiningAction;
use App\Services\ProfessionSelectionService;
use App\Services\StatService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class GatheringService
{
    // Durées de récolte en secondes par ressource (CSV zone_resources)
    private const DURATIONS = [
        'RES-001' => 20,    // pierre
        'RES-002' => 3600,  // minerai de fer
        'RES-003' => 3600,  // minerai de cuivre
        'RES-004' => 3600,  // minerai d'argent
        'RES-005' => 3600,  // minerai d'or
        'RES-036' => 3600,  // charbon
        'RES-040' => 3600,  // gemme
        'RES-006' => 3600,  // rondins de bois
        'RES-037' => 20,    // branche
        'RES-007' => 300,   // menthe sauvage
        'RES-008' => 300,   // aquila
        'RES-009' => 300,   // aconite
        'RES-010' => 300,   // saltare diabolus
        'RES-013' => 1800,  // poisson
        'RES-020' => 900,   // petit gibier
        'RES-021' => 1200,  // gibier moyen
        'RES-022' => 1500,  // gros gibier
        'RES-017' => 600,   // graine de blé
        'RES-014' => 600,   // graine de lin
    ];

    // Niveau minimum de profession requis (CSV zone_resources)
    private const LEVEL_MIN = [
        'RES-003' => 25,  // minerai de cuivre
        'RES-004' => 50,  // minerai d'argent
        'RES-005' => 80,  // minerai d'or
        'RES-040' => 80,  // gemme
        'RES-008' => 25,  // aquila
        'RES-009' => 50,  // aconite
        'RES-010' => 50,  // saltare diabolus
        'RES-021' => 25,  // gibier moyen
        'RES-022' => 50,  // gros gibier
    ];

    public const PROFESSION_BY_RESOURCE = [
        'RES-001' => 'miner',
        'RES-002' => 'miner',
        'RES-003' => 'miner',
        'RES-004' => 'miner',
        'RES-005' => 'miner',
        'RES-036' => 'miner',
        'RES-040' => 'miner',
        'RES-006' => 'lumberjack',
        'RES-037' => 'lumberjack',
        'RES-007' => 'herbalist',
        'RES-008' => 'herbalist',
        'RES-009' => 'herbalist',
        'RES-010' => 'herbalist',
        'RES-013' => 'fisher',
        'RES-020' => 'hunter',
        'RES-021' => 'hunter',
        'RES-022' => 'hunter',
        'RES-017' => 'farmer',
        'RES-014' => 'farmer',
    ];

    private const YIELDS = [
        'RES-001' => [1,   1],   // pierre
        'RES-002' => [15, 25],   // minerai de fer
        'RES-003' => [15, 25],   // minerai de cuivre
        'RES-004' => [8,  12],   // minerai d'argent
        'RES-005' => [3,   7],   // minerai d'or
        'RES-036' => [15, 25],   // charbon
        'RES-040' => [1,   1],   // gemme
        'RES-006' => [15, 25],   // rondins de bois
        'RES-037' => [1,   1],   // branche
        'RES-007' => [3,   7],   // menthe sauvage
        'RES-008' => [3,   7],   // aquila
        'RES-009' => [3,   7],   // aconite
        'RES-010' => [3,   7],   // saltare diabolus
        'RES-013' => [1,   3],   // poisson
        'RES-020' => [1,   1],   // petit gibier
        'RES-021' => [1,   1],   // gibier moyen
        'RES-022' => [1,   1],   // gros gibier
        'RES-017' => [8,  12],   // graine de blé
        'RES-014' => [8,  12],   // graine de lin
    ];

    public function cancelIfActive(GameCharacter $character): void
    {
        $character = $character->fresh();
        $meta = $character->meta ?? [];
        if (isset($meta['gathering_action'])) {
            unset($meta['gathering_action']);
            $character->forceFill(['meta' => $meta])->save();
        }
    }

    public function start(GameCharacter $character, string $resourceKey): array
    {
        app(MovementService::class)->stopIfActive($character);
        $character = $character->fresh();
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

        if ($professionKey && ! app(ProfessionSelectionService::class)->has($character, $professionKey)) {
            throw new RuntimeException("Ce métier n'est pas le vôtre.");
        }

        $level = $professionKey ? app(ProgressionService::class)->level($character, $professionKey) : 0;

        $levelMin = self::LEVEL_MIN[$resource['key']] ?? 0;
        if ($levelMin > 0 && $level < $levelMin) {
            throw new RuntimeException("Niveau {$professionKey} insuffisant (niveau {$levelMin} requis).");
        }

        $baseDuration = self::DURATIONS[$resource['key']] ?? 60;
        $speedBonus = $level > 0 ? intdiv($level, 15) * 2 : 0;
        $duration = max(5, (int) round($baseDuration * (100 - min(50, $speedBonus)) / 100));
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
            app(InventoryService::class)->add($character, $item, $result['quantity']);
            $tool = $this->degradeTool($character, $action['resource_key']);
            $professionKey = $this->professionKeyForResource($action['resource_key']);
            $skill = $professionKey
                ? app(ProgressionService::class)->addXp($character, $professionKey, $this->xpFor($action['resource_key'], $result))
                : null;
            app(StatService::class)->addXp($character, 'agilite', 15);

            unset($meta['gathering_action']);
            $meta['gathering_result'] = [
                'item'          => $item->name,
                'resource_type' => $action['resource_key'],
                'quantity'      => $result['quantity'],
                'tool'          => $tool,
                'profession'    => $skill?->profession->name,
                'level'         => $skill?->level,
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
        $quantity = random_int($min, $max) + intdiv($toolBonus, 4);
        $quantity += (int) floor($quantity * $quantityBonusPercent / 100);

        $px = (float) ($character->precise_x ?? $character->x);
        $py = (float) ($character->precise_y ?? $character->y);
        $parcelMultiplier = app(\App\Services\ClaimService::class)->gatherBonusMultiplier($character, $px, $py);
        $quantity = (int) round($quantity * $parcelMultiplier);

        return [
            'quantity' => max(1, $quantity),
        ];
    }

    private function professionKeyForResource(string $resourceKey): ?string
    {
        return self::PROFESSION_BY_RESOURCE[$resourceKey] ?? null;
    }

    private function xpFor(string $resourceKey, array $result): int
    {
        $base = match (true) {
            in_array($resourceKey, ['RES-006', 'RES-002', 'RES-001'], true) => 14,
            in_array($resourceKey, ['RES-003', 'RES-004', 'RES-005', 'RES-036', 'RES-040', 'RES-007', 'RES-008', 'RES-009', 'RES-010'], true) => 18,
            in_array($resourceKey, ['RES-020', 'RES-021', 'RES-022'], true) => 20,
            in_array($resourceKey, ['RES-013'], true) => 12,
            default => 10,
        };

        return $base + min(8, $result['quantity']);
    }

    private function bestTool(GameCharacter $character, string $resourceKey): ?Inventory
    {
        $toolKeys = match (true) {
            in_array($resourceKey, ['RES-006', 'RES-037'], true)
                => ['OUT-056', 'OUT-057', 'OUT-058'], // haches
            in_array($resourceKey, ['RES-001', 'RES-002', 'RES-003', 'RES-004', 'RES-005', 'RES-036', 'RES-040'], true)
                => ['OUT-053', 'OUT-054', 'OUT-055'], // pioches
            in_array($resourceKey, ['RES-007', 'RES-008', 'RES-009', 'RES-010'], true)
                => ['OUT-062', 'OUT-063', 'OUT-064'], // serpes
            in_array($resourceKey, ['RES-013'], true)
                => ['OUT-065', 'OUT-066'],             // canne / filet
            in_array($resourceKey, ['RES-020', 'RES-021', 'RES-022'], true)
                => ['OUT-067', 'OUT-068', 'OUT-069'], // couteaux
            default => [],
        };

        if ($toolKeys === []) {
            return null;
        }

        return $character->inventory()
            ->whereHas('item', fn ($query) => $query->whereIn('key', $toolKeys))
            ->where(fn ($query) => $query->whereNull('durability')->orWhere('durability', '>', 0))
            ->with('item')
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
