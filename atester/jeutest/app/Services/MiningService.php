<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Item;
use App\Models\MiningAction;
use App\Models\MiningZone;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MiningService
{
    private const ACTION_SECONDS = 3600; // 1 heure réelle
    private const BASE_YIELD     = 20;   // unités de base par extraction
    private const SEARCH_RANGE_BASE = 5; // tuiles minimum de portée de recherche

    // Ressources minables (toutes nécessitent le métier Mineur)
    // La pierre se ramasse via le système de récolte normal (collines/montagnes)
    public const MINABLE_RESOURCES = ['copper', 'coal', 'iron', 'silver', 'gold'];

    // Portée de recherche : base + niveau de mineur (en tuiles)
    private function searchRange(GameCharacter $character): int
    {
        $level = app(ProgressionService::class)->level($character, 'miner');
        return self::SEARCH_RANGE_BASE + $level;
    }

    // ── Recherche ─────────────────────────────────────────────────────────

    public function search(GameCharacter $character, string $resourceType): MiningAction
    {
        $this->checkNoActiveAction($character);
        $this->checkProfessionAccess($character, $resourceType);

        if ($character->endurance < 5) {
            throw new RuntimeException('Endurance insuffisante pour explorer.');
        }

        $character->forceFill(['endurance' => max(0, $character->endurance - 5)])->save();

        return MiningAction::create([
            'type'                 => 'search',
            'user_id'              => $character->user_id,
            'character_id'         => $character->id,
            'search_resource_type' => $resourceType,
            'started_at'           => now(),
            'ends_at'              => now()->addSeconds(self::ACTION_SECONDS),
            'completed'            => false,
        ]);
    }

    // ── Extraction ────────────────────────────────────────────────────────

    public function mine(GameCharacter $character, int $zoneId): MiningAction
    {
        $this->checkNoActiveAction($character);

        $zone = MiningZone::findOrFail($zoneId);

        if ($zone->is_exhausted || $zone->quantite_restante <= 0) {
            throw new RuntimeException('Ce gisement est épuisé.');
        }

        if (! $zone->containsPoint($character->x, $character->y)) {
            throw new RuntimeException('Vous n\'êtes pas dans le rayon de ce gisement.');
        }

        $this->checkProfessionAccess($character, $zone->resource_type);

        if ($character->endurance < 8) {
            throw new RuntimeException('Endurance insuffisante pour miner.');
        }

        $character->forceFill(['endurance' => max(0, $character->endurance - 8)])->save();

        return MiningAction::create([
            'type'         => 'mine',
            'user_id'      => $character->user_id,
            'character_id' => $character->id,
            'zone_id'      => $zone->id,
            'started_at'   => now(),
            'ends_at'      => now()->addSeconds(self::ACTION_SECONDS),
            'completed'    => false,
        ]);
    }

    // ── Complétion ────────────────────────────────────────────────────────

    public function activeFor(GameCharacter $character): ?MiningAction
    {
        $this->completeReadyActions($character);

        return MiningAction::with('zone')
            ->where('user_id', $character->user_id)
            ->where('completed', false)
            ->latest()
            ->first();
    }

    public function completeReadyActions(GameCharacter $character): ?MiningAction
    {
        $action = MiningAction::with('zone')
            ->where('user_id', $character->user_id)
            ->where('completed', false)
            ->where('ends_at', '<=', now())
            ->oldest()
            ->first();

        if (! $action) {
            return null;
        }

        return $action->type === 'search'
            ? $this->completeSearch($character, $action)
            : $this->completeMine($character, $action);
    }

    private function completeSearch(GameCharacter $character, MiningAction $action): MiningAction
    {
        $resourceType = $action->search_resource_type;
        $range        = $this->searchRange($character);
        $cx           = $character->x;
        $cy           = $character->y;

        $found = MiningZone::where('resource_type', $resourceType)
            ->where('is_exhausted', false)
            ->get()
            ->filter(fn ($z) => $z->distanceTo($cx, $cy) <= $range)
            ->sortBy(fn ($z) => $z->distanceTo($cx, $cy))
            ->first();

        if ($found) {
            $dist = round($found->distanceTo($cx, $cy), 1);
            $dx   = $found->x - $cx;
            $dy   = $found->y - $cy;
            $dir  = $this->direction($dx, $dy);
            $message = "Trace de {$resourceType} détectée à {$dist} tuiles vers le {$dir}.";
        } else {
            $message = "Aucune trace de {$resourceType} dans le secteur (portée : {$range} tuiles).";
        }

        $action->forceFill([
            'completed'      => true,
            'result_message' => $message,
            'result'         => ['found' => $found !== null, 'message' => $message],
        ])->save();

        return $action;
    }

    private function completeMine(GameCharacter $character, MiningAction $action): MiningAction
    {
        return DB::transaction(function () use ($character, $action) {
            $zone = MiningZone::lockForUpdate()->find($action->zone_id);

            if (! $zone || $zone->is_exhausted) {
                $action->forceFill([
                    'completed' => true,
                    'result'    => ['error' => 'Gisement épuisé avant la fin de l\'extraction.'],
                ])->save();
                return $action;
            }

            $qty = $this->yield($character, $zone);

            $item = Item::where('key', $zone->resource_type)->first()
                ?? Item::where('key', 'stone')->first();

            app(InventoryService::class)->add($character, $item, $qty);

            $zone->quantite_restante = max(0, $zone->quantite_restante - $qty);
            if ($zone->quantite_restante <= 0) {
                $zone->is_exhausted = true;
            }
            $zone->save();

            $skill = app(ProgressionService::class)->addXp($character, 'miner', 20 + $qty);
            app(StatService::class)->addXp($character, 'force', 20);

            $action->forceFill([
                'completed' => true,
                'result'    => [
                    'item'                => $item->name,
                    'quantity'            => $qty,
                    'quantite_restante'   => $zone->quantite_restante,
                    'quantite_totale'     => $zone->quantite_totale,
                    'exhausted'           => $zone->is_exhausted,
                    'level'               => $skill->level,
                ],
            ])->save();

            return $action;
        });
    }

    // ── Zones proches ─────────────────────────────────────────────────────

    public function nearbyZones(GameCharacter $character): array
    {
        return MiningZone::where('is_exhausted', false)
            ->get()
            ->filter(fn ($z) => $z->containsPoint($character->x, $character->y))
            ->map(fn ($z) => [
                'id'                => $z->id,
                'resource_type'     => $z->resource_type,
                'quantite_restante' => $z->quantite_restante,
                'quantite_totale'   => $z->quantite_totale,
                'radius'            => $z->radius,
            ])
            ->values()
            ->all();
    }

    // ── Helpers privés ────────────────────────────────────────────────────

    private function yield(GameCharacter $character, MiningZone $zone): int
    {
        $level = app(ProgressionService::class)->level($character, 'miner');
        $qty   = (int) round(self::BASE_YIELD * (1 + $level / 100));
        return min($qty, $zone->quantite_restante);
    }

    private function checkNoActiveAction(GameCharacter $character): void
    {
        if (MiningAction::where('user_id', $character->user_id)->where('completed', false)->exists()) {
            throw new RuntimeException('Une action de minage est déjà en cours.');
        }
    }

    private function checkProfessionAccess(GameCharacter $character, string $resourceType): void
    {
        if (! in_array($resourceType, self::MINABLE_RESOURCES, true)) {
            throw new RuntimeException("'{$resourceType}' n'est pas un minerai exploitable.");
        }
        if (! app(ProfessionSelectionService::class)->has($character, 'miner')) {
            throw new RuntimeException('Le métier de Mineur est requis pour extraire ce minéral.');
        }
    }

    private function direction(float $dx, float $dy): string
    {
        $angle = atan2($dy, $dx) * 180 / M_PI;
        return match (true) {
            $angle >= -22.5  && $angle <  22.5  => 'est',
            $angle >=  22.5  && $angle <  67.5  => 'sud-est',
            $angle >=  67.5  && $angle < 112.5  => 'sud',
            $angle >= 112.5  && $angle < 157.5  => 'sud-ouest',
            $angle >= 157.5  || $angle < -157.5 => 'ouest',
            $angle >= -157.5 && $angle < -112.5 => 'nord-ouest',
            $angle >= -112.5 && $angle <  -67.5 => 'nord',
            default                              => 'nord-est',
        };
    }
}
