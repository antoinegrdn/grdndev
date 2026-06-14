<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Character;
use App\Models\ResourceNode;
use App\Models\Settlement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * Retourne les données de la carte dans une fenêtre (viewport).
     * Utilisé par le client pour le polling et le rendu Canvas.
     */
    public function data(Request $request): JsonResponse
    {
        $data = $request->validate([
            'min_x' => 'required|numeric',
            'min_y' => 'required|numeric',
            'max_x' => 'required|numeric',
            'max_y' => 'required|numeric',
        ]);

        [$minX, $minY, $maxX, $maxY] = [
            (float) $data['min_x'],
            (float) $data['min_y'],
            (float) $data['max_x'],
            (float) $data['max_y'],
        ];

        // Ressources dans le viewport (avec respawn check léger)
        $nodes = ResourceNode::whereBetween('pos_x', [$minX, $maxX])
            ->whereBetween('pos_y', [$minY, $maxY])
            ->get()
            ->map(function ($node) {
                $node->checkRespawn();
                return [
                    'id'       => $node->id,
                    'type'     => $node->type,
                    'biome'    => $node->biome,
                    'pos_x'    => $node->pos_x,
                    'pos_y'    => $node->pos_y,
                    'quantity' => $node->quantity,
                    'depleted' => $node->isDepleted(),
                ];
            });

        // Bâtiments dans le viewport
        $buildings = Building::whereBetween('pos_x', [$minX, $maxX])
            ->whereBetween('pos_y', [$minY, $maxY])
            ->get()
            ->map(function ($b) {
                $b->checkCompletion();
                return [
                    'id'          => $b->id,
                    'type'        => $b->type,
                    'name'        => $b->name,
                    'pos_x'       => $b->pos_x,
                    'pos_y'       => $b->pos_y,
                    'is_complete' => $b->is_complete,
                    'progress'    => $b->build_progress,
                    'health'      => $b->health,
                    'max_health'  => $b->max_health,
                ];
            });

        // Autres personnages dans le viewport
        $otherChars = Character::whereBetween('pos_x', [$minX, $maxX])
            ->whereBetween('pos_y', [$minY, $maxY])
            ->with('activeMovement')
            ->get()
            ->map(function ($c) {
                $pos = $c->getCurrentPosition();
                return [
                    'id'    => $c->id,
                    'name'  => $c->name,
                    'pos_x' => $pos['x'],
                    'pos_y' => $pos['y'],
                ];
            });

        // Villes dans le viewport
        $settlements = Settlement::whereBetween('pos_x', [$minX, $maxX])
            ->whereBetween('pos_y', [$minY, $maxY])
            ->get()
            ->map(fn($s) => [
                'id'           => $s->id,
                'name'         => $s->name,
                'pos_x'        => $s->pos_x,
                'pos_y'        => $s->pos_y,
                'level'        => $s->level,
                'level_name'   => $s->level_name,
                'player_count' => $s->player_count,
                'radius'       => $s->radius,
            ]);

        return response()->json([
            'resource_nodes' => $nodes,
            'buildings'      => $buildings,
            'characters'     => $otherChars,
            'settlements'    => $settlements,
            'server_time'    => now()->toISOString(),
        ]);
    }
}
