<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$total = App\Models\Recipe::count();
echo "Total recettes en DB: $total\n\n";

$noIngredients = App\Models\Recipe::whereDoesntHave('ingredients')->get(['key', 'name', 'meta']);
echo "Recettes sans ingredients (" . $noIngredients->count() . ") :\n";
foreach ($noIngredients as $r) {
    $todo = isset($r->meta['todo']) ? ' [TODO]' : '';
    echo "  {$r->key} - {$r->name}{$todo}\n";
}

echo "\nDernières recettes ajoutées :\n";
App\Models\Recipe::orderBy('id', 'desc')->take(5)->get(['key', 'name'])->each(function($r) {
    echo "  {$r->key} - {$r->name}\n";
});
