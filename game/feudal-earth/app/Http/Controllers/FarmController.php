<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Inventory;
use App\Models\Node;
use App\Models\NodeCooldown;
use App\Models\Resource;
use App\Services\LootService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmController extends Controller
{
    public function map()
    {
        $nodes = Node::query()->orderBy('id')->get(['id','key','type','lat','lng','radius_m','cooldown_seconds']);
        $character = Character::where('user_id', Auth::id())->with('profession')->first();

        return view('game.map', [
            'nodes' => $nodes,
            'character' => $character,
        ]);
    }

    public function farm(Request $request, Node $node, LootService $lootService)
    {
        $userId = Auth::id();

        $character = Character::where('user_id', $userId)->with('profession')->first();
        if (!$character) {
            return response()->json(['ok' => false, 'message' => 'Aucun personnage trouvé.'], 422);
        }

        // (V1) Contrôle métier ↔ node type (simple)
        $allowed = match ($node->type) {
            'FOREST' => $character->profession->key === 'woodcutter',
            'MINE'   => $character->profession->key === 'miner',
            'HUNT'   => $character->profession->key === 'hunter',
            'FIELD'  => $character->profession->key === 'farmer',
            default  => false,
        };

        if (!$allowed) {
            return response()->json(['ok' => false, 'message' => 'Ton métier ne correspond pas à ce point de farm.'], 403);
        }

        // Cooldown par node
        $cd = NodeCooldown::where('user_id', $userId)->where('node_id', $node->id)->first();
        $now = Carbon::now();

        if ($cd && $cd->available_at->isFuture()) {
            $seconds = $now->diffInSeconds($cd->available_at);
            return response()->json([
                'ok' => false,
                'message' => "Cooldown actif: {$seconds}s",
                'cooldown_seconds_left' => $seconds,
            ], 429);
        }

        // Roll loot
        $drops = $lootService->roll($node);

        // Convert resource keys -> resource ids
        $keys = collect($drops)->pluck('resource')->unique()->values()->all();
        $resources = Resource::whereIn('key', $keys)->get()->keyBy('key');

        foreach ($drops as $d) {
            $res = $resources->get($d['resource']);
            if (!$res) continue;

            Inventory::addForUser($userId, $res->id, (int)$d['qty']);
        }

        // XP simple
        $character->increment('xp', 10);

        // Reset cooldown
        $availableAt = $now->copy()->addSeconds((int)$node->cooldown_seconds);

        NodeCooldown::updateOrCreate(
            ['user_id' => $userId, 'node_id' => $node->id],
            ['available_at' => $availableAt]
        );

        return response()->json([
            'ok' => true,
            'message' => 'Récolte effectuée.',
            'drops' => $drops,
            'xp_gained' => 10,
            'next_available_at' => $availableAt->toIso8601String(),
        ]);
    }
}
