<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\BuildAction;
use App\Models\Character;
use App\Models\HarvestAction;
use App\Models\InventoryItem;
use App\Models\Movement;
use App\Models\ResourceNode;
use App\Models\Settlement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    private const HARVEST_RANGE   = 60;  // distance max pour récolter
    private const BUILD_RANGE     = 80;  // distance max pour construire
    private const HARVEST_SECONDS = 30;  // secondes pour récolter 1 unité
    private const HARVEST_AMOUNT  = 5;   // unités récoltées par action

    // ──────────────────────────────────────────────
    // STATE
    // ──────────────────────────────────────────────

    public function state(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $character = Character::where('user_id', $user->id)
            ->with(['inventoryItems', 'activeMovement', 'activeHarvest.resourceNode'])
            ->firstOrFail();

        $position = $character->getCurrentPosition();
        $movement = $character->activeMovement()->first();
        $harvest  = $character->activeHarvest()->with('resourceNode')->first();

        // Résoudre la récolte terminée
        if ($harvest && $harvest->isComplete() && !$harvest->completed) {
            $this->resolveHarvest($harvest, $character);
            $harvest->refresh();
        }

        $movementData = null;
        if ($movement && now()->lt($movement->arrives_at)) {
            $movementData = [
                'from_x'            => $movement->from_x,
                'from_y'            => $movement->from_y,
                'to_x'              => $movement->to_x,
                'to_y'              => $movement->to_y,
                'started_at'        => $movement->started_at->toISOString(),
                'arrives_at'        => $movement->arrives_at->toISOString(),
                'progress'          => $movement->progress,
                'remaining_seconds' => $movement->remaining_seconds,
            ];
        }

        $harvestData = null;
        if ($harvest && !$harvest->completed) {
            $harvestData = [
                'resource_type'     => $harvest->resourceNode->type,
                'quantity'          => $harvest->quantity_to_harvest,
                'progress'          => $harvest->progress,
                'remaining_seconds' => $harvest->remaining_seconds,
                'completes_at'      => $harvest->completes_at->toISOString(),
            ];
        }

        return response()->json([
            'character' => [
                'id'       => $character->id,
                'name'     => $character->name,
                'pos_x'    => $position['x'],
                'pos_y'    => $position['y'],
                'speed'    => $character->speed,
                'capacity' => $character->carry_capacity,
                'weight'   => $character->getInventoryWeight(),
            ],
            'movement' => $movementData,
            'harvest'  => $harvestData,
            'inventory' => $character->inventoryItems->mapWithKeys(fn($i) => [
                $i->resource_type => $i->quantity,
            ]),
            'server_time' => now()->toISOString(),
        ]);
    }

    // ──────────────────────────────────────────────
    // MOUVEMENT
    // ──────────────────────────────────────────────

    public function move(Request $request): JsonResponse
    {
        $data = $request->validate([
            'to_x' => 'required|numeric|min:0|max:30000',
            'to_y' => 'required|numeric|min:0|max:30000',
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();
        $character = Character::where('user_id', $user->id)->firstOrFail();

        // Annuler la récolte en cours si elle existe
        $character->activeHarvest()->delete();

        // Position actuelle
        $pos = $character->getCurrentPosition();

        // Supprimer l'ancien mouvement
        Movement::where('character_id', $character->id)->delete();

        $dx       = $data['to_x'] - $pos['x'];
        $dy       = $data['to_y'] - $pos['y'];
        $distance = sqrt($dx * $dx + $dy * $dy);

        if ($distance < 1) {
            return response()->json(['message' => 'Déjà sur place.'], 422);
        }

        // Vitesse : units/minute → secondes de trajet
        $travelSeconds = (int) ceil(($distance / $character->speed) * 60);
        $now           = now();

        // Mettre à jour la pos_x/pos_y avec la position interpolée avant de créer le nouveau mouvement
        $character->update(['pos_x' => $pos['x'], 'pos_y' => $pos['y']]);

        $movement = Movement::create([
            'character_id' => $character->id,
            'from_x'       => $pos['x'],
            'from_y'       => $pos['y'],
            'to_x'         => $data['to_x'],
            'to_y'         => $data['to_y'],
            'started_at'   => $now,
            'arrives_at'   => $now->copy()->addSeconds($travelSeconds),
        ]);

        return response()->json([
            'movement' => [
                'from_x'            => $movement->from_x,
                'from_y'            => $movement->from_y,
                'to_x'              => $movement->to_x,
                'to_y'              => $movement->to_y,
                'distance'          => round($distance, 2),
                'travel_seconds'    => $travelSeconds,
                'started_at'        => $movement->started_at->toISOString(),
                'arrives_at'        => $movement->arrives_at->toISOString(),
            ],
        ]);
    }

    // ──────────────────────────────────────────────
    // RÉCOLTE
    // ──────────────────────────────────────────────

    public function harvest(Request $request): JsonResponse
    {
        $data = $request->validate([
            'resource_node_id' => 'required|integer|exists:resource_nodes,id',
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();
        $character = Character::where('user_id', $user->id)->firstOrFail();

        if ($character->activeMovement()->exists()) {
            return response()->json(['error' => 'Vous êtes en déplacement.'], 422);
        }

        if ($character->activeHarvest()->exists()) {
            return response()->json(['error' => 'Vous récoltez déjà.'], 422);
        }

        $node = ResourceNode::findOrFail($data['resource_node_id']);
        $node->checkRespawn();

        if ($node->isDepleted()) {
            return response()->json(['error' => 'Cette ressource est épuisée.'], 422);
        }

        $distance = $character->distanceTo($node->pos_x, $node->pos_y);
        if ($distance > self::HARVEST_RANGE) {
            return response()->json([
                'error'    => 'Trop loin pour récolter.',
                'distance' => round($distance, 1),
                'range'    => self::HARVEST_RANGE,
            ], 422);
        }

        $qty = min(self::HARVEST_AMOUNT, $node->quantity);
        if (!$character->hasEnoughCapacity($qty)) {
            return response()->json(['error' => 'Inventaire trop lourd.'], 422);
        }

        $durationSeconds = $qty * self::HARVEST_SECONDS;
        $now = now();

        $action = HarvestAction::create([
            'character_id'      => $character->id,
            'resource_node_id'  => $node->id,
            'quantity_to_harvest' => $qty,
            'started_at'        => $now,
            'completes_at'      => $now->copy()->addSeconds($durationSeconds),
            'completed'         => false,
        ]);

        return response()->json([
            'harvest' => [
                'resource_type'  => $node->type,
                'quantity'       => $qty,
                'duration'       => $durationSeconds,
                'completes_at'   => $action->completes_at->toISOString(),
            ],
        ]);
    }

    // ──────────────────────────────────────────────
    // CONSTRUCTION
    // ──────────────────────────────────────────────

    public function build(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type'  => 'required|in:camp,house,warehouse,wall,workshop',
            'pos_x' => 'required|numeric|min:0|max:30000',
            'pos_y' => 'required|numeric|min:0|max:30000',
            'name'  => 'nullable|string|max:100',
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();
        $character = Character::where('user_id', $user->id)->firstOrFail();

        if ($character->isBusy()) {
            return response()->json(['error' => 'Vous êtes occupé.'], 422);
        }

        $cost = Building::COSTS[$data['type']];
        $inventory = $character->inventoryItems->keyBy('resource_type');

        foreach ($cost as $resource => $needed) {
            $have = $inventory->get($resource)?->quantity ?? 0;
            if ($have < $needed) {
                return response()->json([
                    'error'    => "Pas assez de {$resource}.",
                    'need'     => $needed,
                    'have'     => $have,
                ], 422);
            }
        }

        $distance = $character->distanceTo($data['pos_x'], $data['pos_y']);
        if ($distance > self::BUILD_RANGE) {
            return response()->json(['error' => 'Trop loin pour construire.'], 422);
        }

        DB::transaction(function () use ($data, $character, $cost, $inventory) {
            // Déduire les ressources
            foreach ($cost as $resource => $needed) {
                if ($needed > 0) {
                    $item = $inventory->get($resource);
                    $item->decrement('quantity', $needed);
                }
            }

            $duration = Building::BUILD_TIMES[$data['type']];
            $now = now();

            $building = Building::create([
                'name'              => $data['name'] ?? ucfirst($data['type']) . ' de ' . $character->name,
                'type'              => $data['type'],
                'pos_x'             => $data['pos_x'],
                'pos_y'             => $data['pos_y'],
                'built_by'          => $character->id,
                'is_complete'       => false,
                'build_started_at'  => $now,
                'build_completes_at' => $now->copy()->addSeconds($duration),
            ]);

            BuildAction::create([
                'character_id' => $character->id,
                'building_id'  => $building->id,
                'joined_at'    => $now,
            ]);

            // Si c'est un camp, créer automatiquement un hameau
            if ($data['type'] === 'camp') {
                $settlement = Settlement::create([
                    'name'         => $data['name'] ?? 'Camp de ' . $character->name,
                    'mayor_id'     => $character->id,
                    'pos_x'        => $data['pos_x'],
                    'pos_y'        => $data['pos_y'],
                    'level'        => 1,
                    'player_count' => 1,
                ]);
                $character->update(['settlement_id' => $settlement->id]);
                $building->update(['settlement_id' => $settlement->id]);
            }
        });

        return response()->json(['message' => 'Construction démarrée.']);
    }

    // ──────────────────────────────────────────────
    // PRIVÉ
    // ──────────────────────────────────────────────

    private function resolveHarvest(HarvestAction $harvest, Character $character): void
    {
        DB::transaction(function () use ($harvest, $character) {
            $node = $harvest->resourceNode;
            $qty  = min($harvest->quantity_to_harvest, $node->quantity);

            if ($qty > 0) {
                // Ajouter à l'inventaire
                InventoryItem::updateOrCreate(
                    ['character_id' => $character->id, 'resource_type' => $node->type],
                    ['quantity' => DB::raw("quantity + {$qty}")]
                );

                // Diminuer le nœud
                $node->decrement('quantity', $qty);
                if ($node->quantity <= 0) {
                    $node->update(['respawn_at' => now()->addMinutes(30)]);
                }
            }

            $harvest->update(['completed' => true]);
        });
    }
}
