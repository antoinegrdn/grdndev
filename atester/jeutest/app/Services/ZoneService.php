<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\GatheringZone;

class ZoneService
{
    public function nearbyFor(GameCharacter $character): array
    {
        $x = (float) ($character->precise_x ?? $character->x);
        $y = (float) ($character->precise_y ?? $character->y);

        $selectedKeys = app(ProfessionSelectionService::class)->selectedKeys($character)->all();
        $progression  = app(ProgressionService::class);

        return GatheringZone::with('resources')
            ->whereNotNull('center_x_km')
            ->whereNotNull('center_y_km')
            ->get()
            ->filter(fn ($zone) => hypot(
                $x - (float) $zone->center_x_km,
                $y - (float) $zone->center_y_km
            ) <= (float) $zone->radius_km)
            ->values()
            ->map(fn ($zone) => [
                'id'        => $zone->id,
                'code'      => $zone->code,
                'type'      => $zone->type,
                'qualite'   => $zone->qualite,
                'resources' => $zone->resources->map(fn ($r) => [
                    'item_key'        => $r->item_key,
                    'item_nom'        => $r->item_nom,
                    'profession_key'  => $r->profession_key,
                    'niveau_min'      => $r->niveau_min,
                    'duree_secondes'  => $r->duree_secondes,
                    'rendement_unite' => $r->rendement_unite,
                    'available'       => ! $r->profession_key || in_array($r->profession_key, $selectedKeys),
                    'level_ok'        => ! $r->profession_key || $progression->level($character, $r->profession_key) >= $r->niveau_min,
                ])->values()->all(),
            ])
            ->all();
    }
}
