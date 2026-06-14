<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Race;
use App\Services\CharacterService;
use App\Services\StatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class StatController extends Controller
{
    public function __construct(private StatService $statService) {}

    /** Races disponibles (pour le modal de création) */
    public function races(): JsonResponse
    {
        return response()->json(['races' => $this->statService->availableRaces()]);
    }

    /** Sélection de race + initialisation des stats */
    public function setup(Request $request): JsonResponse
    {
        $data      = $request->validate(['race_key' => 'required|string']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        if ($character->race_id !== null) {
            return response()->json(['error' => 'Race déjà sélectionnée.'], 422);
        }

        $race = Race::where('key', $data['race_key'])->first();
        if (! $race) {
            return response()->json(['error' => 'Race invalide.'], 422);
        }

        $this->statService->initForRace($character, $race);

        return response()->json([
            'message' => 'Personnage initialisé.',
            'stats'   => $this->statService->getStats($character),
            'computed'=> $this->statService->computedValues($character),
        ]);
    }

    /** Stats actuelles du personnage */
    public function show(Request $request): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        if (! $character->race_id) {
            return response()->json(['needs_setup' => true, 'races' => $this->statService->availableRaces()]);
        }

        return response()->json([
            'stats'         => $this->statService->getStats($character),
            'computed'      => $this->statService->computedValues($character),
            'combat_config' => $character->combatConfig,
            'race'          => $character->race,
        ]);
    }

    /** Changer la direction ↑/=/↓ d'une stat */
    public function setDirection(Request $request): JsonResponse
    {
        $data = $request->validate([
            'stat_key'  => 'required|string',
            'direction' => 'required|in:up,hold,down',
        ]);

        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        try {
            $this->statService->setDirection($character, $data['stat_key'], $data['direction']);

            return response()->json([
                'message' => 'Direction mise à jour.',
                'stats'   => $this->statService->getStats($character),
            ]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /** Configurer la posture de combat */
    public function setCombatConfig(Request $request): JsonResponse
    {
        $data = $request->validate([
            'position' => 'nullable|in:avant_garde,centre,arriere_garde,eclaireur,convoi',
            'posture'  => 'nullable|in:offensive,equilibree,defensive',
            'skill_primary'   => 'nullable|string|max:64',
            'skill_secondary' => 'nullable|string|max:64',
            'auto_potion_threshold'  => 'nullable|integer|min:0|max:100',
            'auto_retreat_threshold' => 'nullable|integer|min:0|max:100',
        ]);

        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        $config = $character->combatConfig ?? new \App\Models\CharacterCombatConfig(['character_id' => $character->id]);
        $config->forceFill(array_filter($data, fn ($v) => $v !== null))->save();

        return response()->json(['message' => 'Configuration de combat mise à jour.', 'combat_config' => $config]);
    }
}
