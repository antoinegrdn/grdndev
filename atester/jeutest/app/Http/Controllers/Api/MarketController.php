<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Item;
use App\Models\MarketListing;
use App\Services\CharacterService;
use App\Services\MarketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarketController extends Controller
{
    public function __construct(
        private CharacterService $characterService,
        private MarketService $marketService,
    ) {}

    // Liste des annonces actives d'un marché
    public function index(Request $request, Building $building): JsonResponse
    {
        abort_if($building->key !== 'market', 422, 'Ce bâtiment n\'est pas un marché.');

        $listings = MarketListing::where('building_id', $building->id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->with('item', 'seller')
            ->latest()
            ->paginate(50);

        return response()->json($listings);
    }

    // Poster une annonce
    public function store(Request $request, Building $building): JsonResponse
    {
        $data = $request->validate([
            'item_id'       => 'required|integer|exists:items,id',
            'quantity'      => 'required|integer|min:1',
            'price_copper'  => 'required|integer|min:1',
        ]);

        $me      = $this->characterService->firstOrCreateFor($request->user());
        $item    = Item::findOrFail($data['item_id']);
        $listing = $this->marketService->list($me, $building, $item, $data['quantity'], $data['price_copper']);

        return response()->json(['listing' => $listing->load('item')], 201);
    }

    // Acheter une annonce
    public function buy(Request $request, Building $building, MarketListing $listing): JsonResponse
    {
        abort_if($listing->building_id !== $building->id, 404);

        $me = $this->characterService->firstOrCreateFor($request->user());
        $this->marketService->buy($me, $listing);

        return response()->json(['ok' => true]);
    }

    // Annuler sa propre annonce
    public function cancel(Request $request, Building $building, MarketListing $listing): JsonResponse
    {
        abort_if($listing->building_id !== $building->id, 404);

        $me = $this->characterService->firstOrCreateFor($request->user());
        $this->marketService->cancel($me, $listing);

        return response()->json(['ok' => true]);
    }

    // Portefeuille du joueur
    public function wallet(Request $request): JsonResponse
    {
        $me = $this->characterService->firstOrCreateFor($request->user());

        return response()->json([
            'total_copper' => $this->marketService->totalCopper($me),
            'display'      => $this->formatCopper($this->marketService->totalCopper($me)),
        ]);
    }

    private function formatCopper(int $copper): string
    {
        $or     = intdiv($copper, MarketService::COPPER_PER_GOLD);
        $copper -= $or * MarketService::COPPER_PER_GOLD;
        $argent  = intdiv($copper, MarketService::COPPER_PER_SILVER);
        $copper -= $argent * MarketService::COPPER_PER_SILVER;

        $parts = [];
        if ($or)     $parts[] = "{$or}or";
        if ($argent) $parts[] = "{$argent}ag";
        if ($copper) $parts[] = "{$copper}cu";

        return $parts ? implode(' ', $parts) : '0cu';
    }
}
