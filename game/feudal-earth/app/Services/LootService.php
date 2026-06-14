<?php

namespace App\Services;

use App\Models\Node;

class LootService
{
    /**
     * Retourne un tableau de gains:
     * [
     *   ['resource' => 'wood', 'qty' => 2],
     *   ...
     * ]
     */
    public function roll(Node $node): array
    {
        $table = $node->loot_table_json ?? [];
        $rolls = (int)($table['rolls'] ?? 1);
        $drops = $table['drops'] ?? [];

        $result = [];

        for ($i=0; $i<$rolls; $i++) {
            foreach ($drops as $drop) {
                $chance = (float)($drop['chance'] ?? 1.0);
                if ($chance <= 0) continue;

                if ($this->randFloat() > $chance) {
                    continue;
                }

                // Drop simple
                if (!isset($drop['type'])) {
                    $resource = $drop['resource'] ?? null;
                    if (!$resource) continue;

                    $qty = $this->randInt((int)($drop['min'] ?? 1), (int)($drop['max'] ?? 1));
                    $this->push($result, $resource, $qty);
                    continue;
                }

                // Pool pondéré (ex: minerais 20%)
                if (($drop['type'] ?? '') === 'weighted_pool') {
                    $picked = $this->weightedPick($drop['pool'] ?? []);
                    if (!$picked) continue;

                    $qty = $this->randInt((int)($drop['min'] ?? 1), (int)($drop['max'] ?? 1));
                    $this->push($result, $picked, $qty);
                    continue;
                }
            }
        }

        return array_values($result);
    }

    private function push(array &$result, string $resourceKey, int $qty): void
    {
        if ($qty <= 0) return;

        if (!isset($result[$resourceKey])) {
            $result[$resourceKey] = ['resource' => $resourceKey, 'qty' => 0];
        }
        $result[$resourceKey]['qty'] += $qty;
    }

    private function weightedPick(array $pool): ?string
    {
        $sum = 0;
        foreach ($pool as $p) {
            $sum += max(0, (int)($p['weight'] ?? 0));
        }
        if ($sum <= 0) return null;

        $r = random_int(1, $sum);
        $acc = 0;

        foreach ($pool as $p) {
            $w = max(0, (int)($p['weight'] ?? 0));
            $acc += $w;
            if ($r <= $acc) {
                return $p['resource'] ?? null;
            }
        }

        return null;
    }

    private function randInt(int $min, int $max): int
    {
        if ($max < $min) [$min, $max] = [$max, $min];
        return random_int($min, $max);
    }

    private function randFloat(): float
    {
        return random_int(0, 1_000_000) / 1_000_000;
    }
}
