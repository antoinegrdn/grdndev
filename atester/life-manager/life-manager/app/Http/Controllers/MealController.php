<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use App\Models\ShoppingItem;
use App\Models\ShoppingList;
use App\Http\Requests\Meal\AddToShoppingRequest;
use App\Http\Requests\Meal\StoreMealRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function index(Request $request)
    {
        $household = $this->household();

        // Lundi de la semaine demandée (ou semaine courante)
        $weekStart = $request->input('week')
            ? Carbon::parse($request->input('week'))->startOfWeek(Carbon::MONDAY)
            : Carbon::now()->startOfWeek(Carbon::MONDAY);

        $meals = MealPlan::where('household_id', $household->id)
            ->whereDate('week_start', $weekStart->format('Y-m-d'))
            ->get()
            ->groupBy(fn($m) => $m->day_of_week . '_' . $m->meal_type);

        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');

        return view('meals.index', compact('meals', 'weekStart', 'prevWeek', 'nextWeek'));
    }

    public function store(StoreMealRequest $request)
    {
        $household = $this->household();
        $data      = $request->validated();

        MealPlan::create(array_merge($data, ['household_id' => $household->id]));

        return back()->with('success', 'Repas ajouté !');
    }

    public function destroy(MealPlan $meal)
    {
        $this->authorize('manage', $meal);
        $meal->delete();

        return back()->with('success', 'Repas supprimé.');
    }

    public function addToShopping(AddToShoppingRequest $request)
    {
        $household = $this->household();
        $data      = $request->validated();

        // Récupérer ou créer la liste active
        $list = $data['list_id']
            ? ShoppingList::find($data['list_id'])
            : ShoppingList::where('household_id', $household->id)->latest()->first();

        if (!$list) {
            $list = ShoppingList::create([
                'household_id' => $household->id,
                'name'         => 'Liste de courses',
            ]);
        }

        // Ajouter chaque ligne comme item
        foreach (array_filter(array_map('trim', explode("\n", $data['items']))) as $itemName) {
            ShoppingItem::create([
                'shopping_list_id' => $list->id,
                'name'             => $itemName,
                'is_checked'       => false,
            ]);
        }

        return back()->with('success', 'Ingrédients ajoutés à la liste de courses !');
    }
}
