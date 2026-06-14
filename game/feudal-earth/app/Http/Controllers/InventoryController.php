<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index()
    {
        $rows = Inventory::where('user_id', Auth::id())
            ->with('resource')
            ->orderByDesc('quantity')
            ->get();

        return view('game.inventory', [
            'rows' => $rows,
        ]);
    }
}
