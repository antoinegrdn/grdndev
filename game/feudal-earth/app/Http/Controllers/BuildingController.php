<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Character;
use App\Models\Inventory;
use App\Models\Node;
use App\Models\Resource;
use App\Services\GpsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuildingController extends Controller
{
    /**
     * Pose un bâtiment sur une node.
     * POST /game/nodes/{node}/buildings
     */
    public function store(Request $request, Node $node): JsonResponse
    {
        $data = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $userId = Auth::id();

        // --- Vérification GPS ---
        $radius = $node->radius_m ?? 50;
        $distance = (int) GpsService::distance($data['lat'], $data['lng'], $node->lat, $node->lng);

        if ($distance > $radius) {
            return response()->json([
                'ok'      => false,
                'message' => "Tu es trop loin de cette node. ({$distance}m, rayon: {$radius}m)",
            ], 403);
        }

        // --- Vérification personnage / profession ---
        $character = Character::where('user_id', $userId)->with('profession')->first();
        if (!$character) {
            return response()->json(['ok' => false, 'message' => 'Aucun personnage trouvé.'], 422);
        }

        // Trouver le type de bâtiment compatible avec cette node ET cette profession
        $buildingTypeKey = $this->resolveBuildingType($node->type, $character->profession->key);
        if (!$buildingTypeKey) {
            return response()->json([
                'ok'      => false,
                'message' => 'Ton métier ne peut pas construire sur ce type de node.',
            ], 403);
        }

        // --- Créer le bâtiment ---
        $building = Building::create([
            'user_id'           => $userId,
            'node_id'           => $node->id,
            'building_type_key' => $buildingTypeKey,
            'level'             => 1,
            'last_collected_at' => now(),
        ]);

        $config = config("buildings.{$buildingTypeKey}");

        return response()->json([
            'ok'          => true,
            'message'     => "{$config['name']} posé avec succès !",
            'building_id' => $building->id,
            'type'        => $buildingTypeKey,
            'name'        => $config['name'],
        ], 201);
    }

    /**
     * Récolte les ressources d'un bâtiment.
     * POST /game/buildings/{building}/collect
     */
    public function collect(Request $request, Building $building): JsonResponse
    {
        if ($building->user_id !== Auth::id()) {
            return response()->json(['ok' => false, 'message' => 'Ce bâtiment ne t\'appartient pas.'], 403);
        }

        $data = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        // --- Vérification GPS ---
        $node = $building->node;
        $radius = $node->radius_m ?? 50;
        $distance = (int) GpsService::distance($data['lat'], $data['lng'], $node->lat, $node->lng);

        if ($distance > $radius) {
            return response()->json([
                'ok'      => false,
                'message' => "Tu es trop loin pour récolter. ({$distance}m, rayon: {$radius}m)",
            ], 403);
        }

        // --- Calcul de la production ---
        $amount = $building->storedAmount();

        if ($amount <= 0) {
            return response()->json(['ok' => false, 'message' => 'Rien à récolter pour l\'instant.'], 422);
        }

        $config = $building->config();
        $resource = Resource::where('key', $config['resource_key'])->first();

        if (!$resource) {
            return response()->json(['ok' => false, 'message' => 'Ressource introuvable.'], 500);
        }

        // --- Ajouter à l'inventaire + reset timer ---
        Inventory::addForUser(Auth::id(), $resource->id, $amount);
        $building->update(['last_collected_at' => now()]);

        return response()->json([
            'ok'           => true,
            'message'      => "Tu as récolté {$amount} {$resource->name}.",
            'collected'    => $amount,
            'resource_key' => $config['resource_key'],
            'resource_name'=> $resource->name,
        ]);
    }

    /**
     * Liste les bâtiments d'une node (tous joueurs + infos propres au joueur).
     * GET /game/nodes/{node}/buildings
     */
    public function index(Node $node): JsonResponse
    {
        $userId = Auth::id();

        $buildings = Building::with('user:id,name')
            ->where('node_id', $node->id)
            ->get()
            ->map(function (Building $b) use ($userId) {
                $config = $b->config();
                return [
                    'id'               => $b->id,
                    'owner_name'       => $b->user->name,
                    'is_mine'          => $b->user_id === $userId,
                    'building_type_key'=> $b->building_type_key,
                    'name'             => $config['name'] ?? $b->building_type_key,
                    'level'            => $b->level,
                    'stored_amount'    => $b->user_id === $userId ? $b->storedAmount() : null,
                    'storage_cap'      => ($config['storage_cap'] ?? 0) * $b->level,
                    'production_rate'  => ($config['production_rate'] ?? 0) * $b->level,
                    'resource_key'     => $config['resource_key'] ?? null,
                    'last_collected_at'=> $b->last_collected_at->toIso8601String(),
                ];
            });

        return response()->json(['ok' => true, 'buildings' => $buildings]);
    }

    // -----------------------------------------------------------------------

    /** Retourne la clé du bâtiment compatible (node_type + profession_key). */
    private function resolveBuildingType(string $nodeType, string $professionKey): ?string
    {
        foreach (config('buildings') as $key => $cfg) {
            if ($cfg['node_type'] === $nodeType && $cfg['profession_key'] === $professionKey) {
                return $key;
            }
        }
        return null;
    }
}
