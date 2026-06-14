<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\MapTile;
use App\Models\MiningAction;
use App\Models\ResourceNode;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MiningService
{
    private const ACTION_SECONDS = 60;

    private const UNLOCKS = [
        'stone' => 0,
        'clay' => 0,
        'sand' => 0,
        'copper' => 5,
        'coal' => 10,
        'iron' => 15,
        'silver' => 40,
        'gold' => 55,
        'gems' => 70,
    ];

    private const YIELDS = [
        'stone' => [5, 15],
        'clay' => [4, 12],
        'sand' => [4, 12],
        'copper' => [1, 6],
        'coal' => [1, 6],
        'iron' => [1, 5],
        'silver' => [1, 3],
        'gold' => [1, 2],
        'gems' => [1, 1],
    ];

    public function start(GameCharacter $character, float $x, float $y): MiningAction
    {
        app(MovementService::class)->completeIfArrived($character);
        $this->completeReadyActions($character);

        if (MiningAction::where('user_id', $character->user_id)->where('completed', false)->exists()) {
            throw new RuntimeException('Vous minez deja un autre gisement.');
        }

        if (abs($character->x - $x) + abs($character->y - $y) > 1) {
            throw new RuntimeException('Gisement trop eloigne.');
        }

        if ($character->endurance < 8) {
            throw new RuntimeException('Endurance insuffisante pour miner.');
        }

        $tile = app(WorldGeneratorService::class)->tile((int) floor($x), (int) floor($y));
        app(WorldGeneratorService::class)->ensureMiningNodesFor($tile);
        $node = $this->chooseNode($character, $tile);

        if (! $node) {
            throw new RuntimeException('Cette zone ne contient pas de gisement exploitable.');
        }

        return DB::transaction(function () use ($character, $node) {
            $this->regenerate($node);
            $character->forceFill(['endurance' => max(0, $character->endurance - 8)])->save();

            return MiningAction::create([
                'user_id' => $character->user_id,
                'character_id' => $character->id,
                'node_id' => $node->id,
                'started_at' => now(),
                'ends_at' => now()->addSeconds(self::ACTION_SECONDS),
            ]);
        });
    }

    public function activeFor(GameCharacter $character): ?MiningAction
    {
        $this->completeReadyActions($character);

        return MiningAction::with('node')
            ->where('user_id', $character->user_id)
            ->where('completed', false)
            ->latest()
            ->first();
    }

    public function completeReadyActions(GameCharacter $character): ?MiningAction
    {
        $action = MiningAction::with('node')
            ->where('user_id', $character->user_id)
            ->where('completed', false)
            ->where('ends_at', '<=', now())
            ->oldest()
            ->first();

        if (! $action) {
            return null;
        }

        return DB::transaction(function () use ($character, $action) {
            /** @var ResourceNode $node */
            $node = ResourceNode::lockForUpdate()->findOrFail($action->node_id);
            $this->regenerate($node);

            $result = $this->mineResult($character, $node);
            $item = Item::where('key', $node->resource_type)->firstOrFail();
            app(InventoryService::class)->add($character, $item, $result['quantity'], $result['quality']);

            $node->reserve_remaining = max(0, $node->reserve_remaining - $result['quantity']);
            $node->save();
            $tool = $this->degradePickaxe($character);

            $skill = app(ProgressionService::class)->addXp($character, 'miner', 18 + $node->rarity);
            $action->forceFill([
                'completed' => true,
                'result' => [
                    'item' => $item->name,
                    'resource_type' => $node->resource_type,
                    'quantity' => $result['quantity'],
                    'quality' => $result['quality'],
                    'node_quality' => $node->quality,
                    'reserve_remaining' => $node->reserve_remaining,
                    'reserve_total' => $node->reserve_total,
                    'tool' => $tool,
                    'profession' => $skill->profession->name,
                    'level' => $skill->level,
                ],
            ])->save();

            return $action;
        });
    }

    private function chooseNode(GameCharacter $character, MapTile $tile): ?ResourceNode
    {
        $level = app(ProgressionService::class)->level($character, 'miner');
        $nodes = $tile->resourceNodes()
            ->where('reserve_remaining', '>', 0)
            ->get()
            ->filter(fn (ResourceNode $node) => $level >= (self::UNLOCKS[$node->resource_type] ?? 999));

        if ($nodes->isEmpty()) {
            $nodes = $tile->resourceNodes()
                ->whereIn('resource_type', ['stone', 'clay'])
                ->where('reserve_remaining', '>', 0)
                ->get();
        }

        if ($nodes->isEmpty()) {
            return null;
        }

        $totalWeight = $nodes->sum(fn (ResourceNode $node) => max(1, (int) round(100 / max(1, $node->rarity))));
        $roll = random_int(1, max(1, $totalWeight));
        $cursor = 0;

        foreach ($nodes as $node) {
            $cursor += max(1, (int) round(100 / max(1, $node->rarity)));
            if ($roll <= $cursor) {
                return $node;
            }
        }

        return $nodes->first();
    }

    private function mineResult(GameCharacter $character, ResourceNode $node): array
    {
        [$min, $max] = self::YIELDS[$node->resource_type] ?? [1, 4];
        $level = app(ProgressionService::class)->level($character, 'miner');
        $tool = $this->bestPickaxe($character);
        $toolEfficiency = $tool ? (int) $tool->item->efficiency : 0;
        $toolQuality = $tool ? (int) $tool->quality : 0;
        $remainingRatio = $node->reserve_total > 0 ? $node->reserve_remaining / $node->reserve_total : 0;
        $depletionFactor = max(0.45, $remainingRatio);

        $quantity = (int) floor(($min + random_int(0, max(0, $max - $min))) * $depletionFactor);
        $quantity += intdiv($level, 20) + intdiv($toolEfficiency, 8) + intdiv($node->quality, 35);
        $quantity = max(1, min($max + 4, $quantity));

        $depletionPenalty = (int) round((1 - $depletionFactor) * 8);
        $quality = $node->quality
            + $level
            + intdiv($toolQuality, 5)
            + $this->structureBonus($character)
            - $depletionPenalty
            + random_int(-3, 3);

        return [
            'quantity' => min($quantity, max(1, $node->reserve_remaining)),
            'quality' => max(1, min(100, $quality)),
        ];
    }

    private function bestPickaxe(GameCharacter $character): ?Inventory
    {
        return $character->inventory()
            ->whereHas('item', fn ($q) => $q->whereIn('key', ['stone_pickaxe', 'iron_pickaxe', 'pickaxe']))
            ->where(function ($query) {
                $query->whereNull('durability')->orWhere('durability', '>', 0);
            })
            ->orderByDesc('quality')
            ->first();
    }

    private function degradePickaxe(GameCharacter $character): array
    {
        $tool = $this->bestPickaxe($character);

        if (! $tool || $tool->durability === null) {
            return ['name' => 'Aucun outil', 'durability' => null];
        }

        $tool->durability = max(0, $tool->durability - 1);
        $tool->save();

        return ['name' => $tool->item->name, 'durability' => $tool->durability];
    }

    private function structureBonus(GameCharacter $character): int
    {
        if (! $character->city_id) {
            return 0;
        }

        return (int) min(8, \App\Models\Building::where('city_id', $character->city_id)
            ->whereIn('key', ['forge', 'quarry', 'warehouse', 'town_hall'])
            ->count() * 2);
    }

    private function regenerate(ResourceNode $node): void
    {
        $last = $node->last_regenerated_at ?? $node->updated_at ?? now();
        $minutes = max(0, $last->diffInMinutes(now()));

        if ($minutes <= 0 || $node->reserve_remaining >= $node->reserve_total) {
            $node->forceFill(['last_regenerated_at' => now()])->save();
            return;
        }

        $regen = (int) floor($minutes * $node->regen_rate);
        if ($regen > 0) {
            $node->reserve_remaining = min($node->reserve_total, $node->reserve_remaining + $regen);
        }
        $node->last_regenerated_at = now();
        $node->save();
    }
}
