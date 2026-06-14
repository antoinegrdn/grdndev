<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameCharacter;
use App\Models\Trade;
use App\Models\TradeSlot;
use App\Services\CharacterService;
use App\Services\TradeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TradeController extends Controller
{
    public function __construct(
        private CharacterService $characterService,
        private TradeService $tradeService,
    ) {}

    public function initiate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'receiver_character_id' => 'required_without:receiver_name|nullable|integer|exists:characters,id',
            'receiver_name'         => 'required_without:receiver_character_id|nullable|string|max:60',
        ]);

        $me = $this->characterService->firstOrCreateFor($request->user());

        if (! empty($data['receiver_name'])) {
            $receiver = GameCharacter::where('name', $data['receiver_name'])->firstOrFail();
        } else {
            $receiver = GameCharacter::findOrFail($data['receiver_character_id']);
        }

        abort_if($me->id === $receiver->id, 422, 'Impossible d\'échanger avec vous-même.');

        $trade = $this->tradeService->initiate($me, $receiver);

        return response()->json(['trade' => $trade->load('slots', 'initiator', 'receiver')], 201);
    }

    public function show(Request $request, Trade $trade): JsonResponse
    {
        $me = $this->characterService->firstOrCreateFor($request->user());
        abort_if($trade->initiator_id !== $me->id && $trade->receiver_id !== $me->id, 403);

        return response()->json([
            'trade' => $trade->load('slots.item', 'slots.claimBuilding', 'initiator', 'receiver'),
        ]);
    }

    public function addSlot(Request $request, Trade $trade): JsonResponse
    {
        abort_if(!$trade->isPending(), 422, 'Échange non disponible.');

        $me   = $this->characterService->firstOrCreateFor($request->user());
        $data = $request->validate([
            'type'             => 'required|in:item,parcelle',
            'item_id'          => 'required_if:type,item|integer|exists:items,id',
            'quantity'         => 'required_if:type,item|integer|min:1',
            'quality'          => 'nullable|integer|min:1',
            'claim_building_id' => 'required_if:type,parcelle|integer|exists:claim_buildings,id',
        ]);

        $slot = $data['type'] === 'item'
            ? $this->tradeService->addItemSlot($trade, $me, $data['item_id'], $data['quantity'], $data['quality'] ?? null)
            : $this->tradeService->addParcelleSlot($trade, $me, $data['claim_building_id']);

        return response()->json(['slot' => $slot], 201);
    }

    public function removeSlot(Request $request, Trade $trade, TradeSlot $slot): JsonResponse
    {
        abort_if(!$trade->isPending(), 422, 'Échange non disponible.');

        $me = $this->characterService->firstOrCreateFor($request->user());
        $this->tradeService->removeSlot($trade, $me, $slot);

        return response()->json(['ok' => true]);
    }

    public function confirm(Request $request, Trade $trade): JsonResponse
    {
        abort_if(!$trade->isPending(), 422, 'Échange non disponible.');

        $me = $this->characterService->firstOrCreateFor($request->user());
        $this->tradeService->confirm($trade, $me);

        return response()->json(['trade' => $trade->fresh()]);
    }

    public function cancel(Request $request, Trade $trade): JsonResponse
    {
        $me = $this->characterService->firstOrCreateFor($request->user());
        $this->tradeService->cancel($trade, $me);

        return response()->json(['ok' => true]);
    }
}
