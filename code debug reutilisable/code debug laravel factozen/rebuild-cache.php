<?php
declare(strict_types=1);
header('Content-Type: text/plain; charset=utf-8');

// Charge Laravel
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$kernel->handle($request);

use Illuminate\Support\Facades\Artisan;

// Vide et reconstruit tous les caches
foreach (['optimize:clear', 'config:cache', 'route:cache', 'view:cache'] as $cmd) {
    Artisan::call($cmd);
    echo $cmd . " ... OK\n";
}

// Vide aussi le cache PHP si activé
if (function_exists('opcache_reset')) @opcache_reset();

echo "\n✅ Caches Laravel régénérés avec succès.\n";
