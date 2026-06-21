<?php

namespace App\Services;

use App\Models\Building;
use App\Models\GameCharacter;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\MarketListing;
use App\Services\StatService;
use Illuminate\Support\Facades\DB;

class MarketService
{
    // Taux de conversion : 1 argent = 100 cuivre, 1 or = 10 000 cuivre
    const COPPER_PER_SILVER = 100;
    const COPPER_PER_GOLD   = 10_000;

    const LISTING_DAYS = 14;

    // -------------------------------------------------------------------------
    // Poster une annonce
    // -------------------------------------------------------------------------

    public function list(GameCharacter $seller, Building $market, Item $item, int $quantity, int $priceCopper): MarketListing
    {
        abort_if($market->key !== 'market', 422, 'Ce bâtiment n\'est pas un marché.');
        abort_if($priceCopper < 1, 422, 'Le prix doit être supérieur à 0.');

        $inv = Inventory::where('character_id', $seller->id)
            ->where('item_id', $item->id)
            ->first();

        abort_if(!$inv || $inv->quantity < $quantity, 422, 'Vous n\'avez pas assez de ' . $item->name . '.');

        return DB::transaction(function () use ($seller, $market, $item, $quantity, $priceCopper) {
            // Retirer les items de l'inventaire vendeur (en dépôt sur le marché)
            $inv = Inventory::where('character_id', $seller->id)
                ->where('item_id', $item->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if($inv->quantity < $quantity, 422, 'Quantité insuffisante.');

            $inv->quantity === $quantity ? $inv->delete() : $inv->decrement('quantity', $quantity);

            return MarketListing::create([
                'building_id'  => $market->id,
                'seller_id'    => $seller->id,
                'item_id'      => $item->id,
                'quantity'     => $quantity,
                'price_copper' => $priceCopper,
                'expires_at'   => now()->addDays(self::LISTING_DAYS),
            ]);
        });
    }

    // -------------------------------------------------------------------------
    // Acheter une annonce
    // -------------------------------------------------------------------------

    public function buy(GameCharacter $buyer, MarketListing $listing): void
    {
        abort_if(!$listing->isActive(), 422, 'Cette annonce n\'est plus disponible.');
        abort_if($listing->seller_id === $buyer->id, 422, 'Vous ne pouvez pas acheter votre propre annonce.');

        DB::transaction(function () use ($buyer, $listing) {
            $listing = MarketListing::lockForUpdate()->findOrFail($listing->id);
            abort_if(!$listing->isActive(), 422, 'Cette annonce n\'est plus disponible.');

            $price = $listing->price_copper;
            $this->deductCurrency($buyer, $price);

            // Calcul de la taxe de la ville
            $taxRate  = $listing->building->city->tax_rate ?? 0;
            $taxCoins = (int) floor($price * $taxRate / 100);
            $sellerGets = $price - $taxCoins;

            // Payer le vendeur
            $this->addCurrency($listing->seller, $sellerGets);
            app(StatService::class)->addXp($listing->seller, 'charisme', 60);

            // Taxe → trésorerie du marché (inventaire du bâtiment)
            if ($taxCoins > 0) {
                $this->addCurrencyToBuilding($listing->building, $taxCoins);
            }

            // Donner l'item à l'acheteur
            $dest = Inventory::firstOrNew([
                'character_id' => $buyer->id,
                'item_id'      => $listing->item_id,
                'building_id'  => null,
            ]);
            $dest->quantity = ($dest->quantity ?? 0) + $listing->quantity;
            $dest->save();

            $listing->update([
                'status'    => 'sold',
                'buyer_id'  => $buyer->id,
                'sold_at'   => now(),
            ]);
        });
    }

    // -------------------------------------------------------------------------
    // Annuler une annonce (vendeur récupère ses items)
    // -------------------------------------------------------------------------

    public function cancel(GameCharacter $seller, MarketListing $listing): void
    {
        abort_if($listing->seller_id !== $seller->id, 403, 'Vous n\'êtes pas le vendeur.');
        abort_if(!$listing->isActive(), 422, 'Cette annonce n\'est plus annulable.');

        DB::transaction(function () use ($seller, $listing) {
            $listing = MarketListing::lockForUpdate()->findOrFail($listing->id);
            abort_if(!$listing->isActive(), 422, 'Cette annonce n\'est plus annulable.');

            // Rendre les items au vendeur
            $inv = Inventory::firstOrNew([
                'character_id' => $seller->id,
                'item_id'      => $listing->item_id,
                'building_id'  => null,
            ]);
            $inv->quantity = ($inv->quantity ?? 0) + $listing->quantity;
            $inv->save();

            $listing->update(['status' => 'cancelled']);
        });
    }

    // -------------------------------------------------------------------------
    // Helpers monnaie
    // -------------------------------------------------------------------------

    public function totalCopper(GameCharacter $character): int
    {
        $cuivre = $this->coinQty($character, 'MON-001');
        $argent = $this->coinQty($character, 'MON-002');
        $or     = $this->coinQty($character, 'MON-003');

        return $cuivre + ($argent * self::COPPER_PER_SILVER) + ($or * self::COPPER_PER_GOLD);
    }

    private function coinQty(GameCharacter $character, string $itemKey): int
    {
        return Inventory::where('character_id', $character->id)
            ->whereHas('item', fn ($q) => $q->where('key', $itemKey))
            ->value('quantity') ?? 0;
    }

    /** Point d'entrée public pour dépenser X cuivres depuis d'autres services */
    public function spend(GameCharacter $character, int $copper): void
    {
        $this->deductCurrency($character, $copper);
    }

    private function deductCurrency(GameCharacter $character, int $copper): void
    {
        abort_if($this->totalCopper($character) < $copper, 422, 'Vous n\'avez pas assez de monnaie.');

        // Déduit en commençant par les pièces de plus haute valeur
        foreach ([['MON-003', self::COPPER_PER_GOLD], ['MON-002', self::COPPER_PER_SILVER], ['MON-001', 1]] as [$key, $value]) {
            if ($copper <= 0) break;

            $inv = Inventory::where('character_id', $character->id)
                ->whereHas('item', fn ($q) => $q->where('key', $key))
                ->lockForUpdate()
                ->first();

            if (!$inv || $inv->quantity === 0) continue;

            $coinsToUse = min($inv->quantity, (int) ceil($copper / $value));
            $copperSpent = $coinsToUse * $value;

            $inv->quantity === $coinsToUse ? $inv->delete() : $inv->decrement('quantity', $coinsToUse);

            // Rendre la monnaie si on a trop payé
            $change = $copperSpent - $copper;
            if ($change > 0) {
                $this->addCurrency($character, $change);
            }

            $copper -= $copperSpent - $change;
        }
    }

    private function addCurrency(GameCharacter $character, int $copper): void
    {
        // Convertit en pièces de plus haute valeur possible
        $or     = intdiv($copper, self::COPPER_PER_GOLD);
        $copper -= $or * self::COPPER_PER_GOLD;
        $argent  = intdiv($copper, self::COPPER_PER_SILVER);
        $copper -= $argent * self::COPPER_PER_SILVER;

        foreach ([['MON-003', $or], ['MON-002', $argent], ['MON-001', $copper]] as [$key, $qty]) {
            if ($qty <= 0) continue;
            $itemId = Item::where('key', $key)->value('id');
            $inv = Inventory::firstOrNew(['character_id' => $character->id, 'item_id' => $itemId, 'building_id' => null]);
            $inv->quantity = ($inv->quantity ?? 0) + $qty;
            $inv->save();
        }
    }

    private function addCurrencyToBuilding(Building $building, int $copper): void
    {
        $itemId = Item::where('key', 'MON-001')->value('id');
        $inv = Inventory::firstOrNew(['building_id' => $building->id, 'item_id' => $itemId, 'character_id' => null]);
        $inv->quantity = ($inv->quantity ?? 0) + $copper;
        $inv->save();
    }
}
