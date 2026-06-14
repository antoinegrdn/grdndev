<?php

namespace App\Services;

use App\Models\ClaimBuilding;
use App\Models\GameCharacter;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Trade;
use App\Models\TradeSlot;
use Illuminate\Support\Facades\DB;

class TradeService
{
    public function initiate(GameCharacter $initiator, GameCharacter $receiver): Trade
    {
        return Trade::create([
            'initiator_id' => $initiator->id,
            'receiver_id'  => $receiver->id,
            'expires_at'   => now()->addMinutes(10),
        ]);
    }

    public function addItemSlot(Trade $trade, GameCharacter $character, int $itemId, int $quantity, ?int $quality): TradeSlot
    {
        $side = $this->sideFor($trade, $character);

        $inv = Inventory::where('character_id', $character->id)
            ->where('item_id', $itemId)
            ->when($quality, fn ($q) => $q->where('quality', $quality))
            ->first();

        abort_if(!$inv || $inv->quantity < $quantity, 422, 'Inventaire insuffisant.');

        $this->resetConfirmations($trade);

        return TradeSlot::create([
            'trade_id' => $trade->id,
            'side'     => $side,
            'type'     => 'item',
            'item_id'  => $itemId,
            'quantity' => $quantity,
            'quality'  => $quality,
        ]);
    }

    public function addParcelleSlot(Trade $trade, GameCharacter $character, int $claimBuildingId): TradeSlot
    {
        $side = $this->sideFor($trade, $character);

        abort_unless(
            ClaimBuilding::where('id', $claimBuildingId)->where('owner_id', $character->user_id)->exists(),
            403,
            'Vous ne possédez pas cette parcelle.'
        );

        $this->resetConfirmations($trade);

        return TradeSlot::create([
            'trade_id'         => $trade->id,
            'side'             => $side,
            'type'             => 'parcelle',
            'claim_building_id' => $claimBuildingId,
        ]);
    }

    public function removeSlot(Trade $trade, GameCharacter $character, TradeSlot $slot): void
    {
        $side = $this->sideFor($trade, $character);
        abort_if($slot->side !== $side, 403, 'Ce slot ne vous appartient pas.');

        $slot->delete();
        $this->resetConfirmations($trade);
    }

    public function confirm(Trade $trade, GameCharacter $character): void
    {
        $side = $this->sideFor($trade, $character);

        $trade->update(
            $side === 'initiator'
                ? ['confirmed_by_initiator' => true]
                : ['confirmed_by_receiver' => true]
        );

        $trade->refresh();

        if ($trade->confirmed_by_initiator && $trade->confirmed_by_receiver) {
            $this->execute($trade);
        }
    }

    public function cancel(Trade $trade, GameCharacter $character): void
    {
        $this->sideFor($trade, $character);
        $trade->update(['status' => 'cancelled']);
    }

    // -------------------------------------------------------------------------

    private function execute(Trade $trade): void
    {
        DB::transaction(function () use ($trade) {
            $trade = Trade::lockForUpdate()->with('slots')->findOrFail($trade->id);

            abort_if($trade->status !== 'pending', 422, 'Échange déjà traité.');

            $initiator = $trade->initiator;
            $receiver  = $trade->receiver;

            foreach ($trade->slots as $slot) {
                $from = $slot->side === 'initiator' ? $initiator : $receiver;
                $to   = $slot->side === 'initiator' ? $receiver  : $initiator;

                if ($slot->type === 'item') {
                    $this->transferItem($from, $to, $slot->item_id, $slot->quantity, $slot->quality);
                } elseif ($slot->type === 'parcelle') {
                    ClaimBuilding::where('id', $slot->claim_building_id)
                        ->where('owner_id', $from->user_id)
                        ->update(['owner_id' => $to->user_id]);

                    // Acte de propriété au nouveau propriétaire
                    $acte = Item::where('key', 'DOC-098')->first();
                    if ($acte) {
                        app(InventoryService::class)->add($to, $acte, 1);
                    }
                }
            }

            $trade->update(['status' => 'confirmed']);
        });
    }

    private function transferItem(GameCharacter $from, GameCharacter $to, int $itemId, int $qty, ?int $quality): void
    {
        $source = Inventory::where('character_id', $from->id)
            ->where('item_id', $itemId)
            ->when($quality, fn ($q) => $q->where('quality', $quality))
            ->lockForUpdate()
            ->first();

        abort_if(!$source || $source->quantity < $qty, 422, "Quantité insuffisante au moment de l'échange.");

        $source->quantity === $qty ? $source->delete() : $source->decrement('quantity', $qty);

        $dest = Inventory::firstOrNew([
            'character_id' => $to->id,
            'item_id'      => $itemId,
            'quality'      => $quality ?? 1,
            'building_id'  => null,
        ]);
        $dest->quantity = ($dest->quantity ?? 0) + $qty;
        $dest->save();
    }

    private function resetConfirmations(Trade $trade): void
    {
        $trade->update(['confirmed_by_initiator' => false, 'confirmed_by_receiver' => false]);
    }

    private function sideFor(Trade $trade, GameCharacter $character): string
    {
        if ($trade->initiator_id === $character->id) return 'initiator';
        if ($trade->receiver_id  === $character->id) return 'receiver';
        abort(403, 'Vous ne participez pas à cet échange.');
    }
}
