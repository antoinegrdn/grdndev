<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\Item;
use App\Models\MiningAction;
use App\Models\Recipe;
use App\Services\GatheringService;
use App\Services\MovementService;
use App\Services\StatService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CraftingService
{
    public function craft(GameCharacter $character, string $recipeKey): array
    {
        app(MovementService::class)->stopIfActive($character);
        $character = $character->fresh();
        app(MiningService::class)->completeReadyActions($character);

        if (MiningAction::where('user_id', $character->user_id)->where('completed', false)->exists()) {
            throw new RuntimeException('Vous etes occupe a miner.');
        }
        app(GatheringService::class)->cancelIfActive($character);

        return DB::transaction(function () use ($character, $recipeKey) {
            $recipe = Recipe::with(['ingredients.item', 'resultItem', 'profession'])->where('key', $recipeKey)->firstOrFail();
            $progression = app(ProgressionService::class);

            if ($recipe->profession && ! app(ProfessionSelectionService::class)->has($character, $recipe->profession->key)) {
                throw new RuntimeException('Metier non selectionne.');
            }

            if ($recipe->profession && $progression->level($character, $recipe->profession->key) < $recipe->required_level) {
                throw new RuntimeException('Niveau de métier insuffisant.');
            }

            if ($recipe->station_key) {
                $buildingService = app(BuildingService::class);
                $stationBuilding = $buildingService->getNearbyBuilding($character, $recipe->station_key);

                if (! $stationBuilding) {
                    throw new RuntimeException("Batiment requis a moins de 500m: {$recipe->station_key}.");
                }

                // Frappe de monnaie réservée au maire de la ville
                if ($recipe->station_key === 'town_hall') {
                    $mayorId = $stationBuilding->city?->mayor_user_id;
                    if ((int) $mayorId !== (int) $character->user_id) {
                        throw new RuntimeException('Seul le maire peut frapper de la monnaie.');
                    }
                }
            }

            $inventory = app(InventoryService::class);
            foreach ($recipe->ingredients as $ingredient) {
                if (! $inventory->has($character, $ingredient->item, $ingredient->quantity)) {
                    throw new RuntimeException("Ressource manquante: {$ingredient->item->name}.");
                }
            }

            foreach ($recipe->ingredients as $ingredient) {
                $inventory->remove($character, $ingredient->item, $ingredient->quantity);
            }

            if (! $recipe->resultItem) {
                throw new RuntimeException('Cette recette produit une construction, utilisez l’onglet construction.');
            }

            $inventory->add($character, $recipe->resultItem, $recipe->result_quantity, $recipe->resultItem->durability);

            $result = [
                'item'     => $recipe->resultItem->name,
                'quantity' => $recipe->result_quantity,
            ];

            // Secondary output (ex: peau lors du dépeçage)
            $meta = $recipe->meta ?? [];
            if (isset($meta['secondary_output'])) {
                $secondary = $meta['secondary_output'];
                $secondaryItem = Item::where('key', $secondary['item_key'])->first();
                if ($secondaryItem) {
                    $inventory->add($character, $secondaryItem, $secondary['quantity'], $secondaryItem->durability);
                    $result['secondary'] = ['item' => $secondaryItem->name, 'quantity' => $secondary['quantity']];
                }
            }

            if ($recipe->profession) {
                $progression->addXp($character, $recipe->profession->key, 14 + $recipe->craft_seconds);
            }

            app(StatService::class)->addXp($character, 'intelligence', 40);

            return $result;
        });
    }
}
