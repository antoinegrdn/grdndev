<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClaimBuilding;
use App\Services\CharacterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function __construct(private CharacterService $characterService) {}

    public function index(Request $request): JsonResponse
    {
        $me = $this->characterService->firstOrCreateFor($request->user());

        $properties = ClaimBuilding::where('owner_id', $me->user_id)
            ->with('claim')
            ->get()
            ->map(fn ($p) => [
                'id'            => $p->id,
                'building_type' => $p->building_type,
                'name'          => $p->name,
                'level'         => $p->level,
                'durability'    => $p->durability,
                'max_durability'=> $p->max_durability,
                'storage_kg'    => $p->storage_kg,
                'claim' => $p->claim ? [
                    'id'   => $p->claim->id,
                    'name' => $p->claim->name,
                    'x'    => (float) $p->claim->x,
                    'y'    => (float) $p->claim->y,
                ] : null,
            ]);

        return response()->json(['properties' => $properties]);
    }
}
