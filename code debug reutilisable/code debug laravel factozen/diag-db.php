<?php
declare(strict_types=1);
header('Content-Type: text/plain; charset=utf-8');

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$kernel->handle($request);

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

$cfg = Config::get('database.connections.mysql');
$pwd  = $cfg['password'] ?? null;
$pwdInfo = is_null($pwd) ? 'NULL' : (strlen($pwd) ? 'SET('.strlen($pwd).' chars)' : 'EMPTY');

echo "APP_DEBUG: ".(config('app.debug')?'true':'false')."\n\n";
echo "[CONFIG mysql]\n";
echo "host=".$cfg['host']."\n";
echo "db=".$cfg['database']."\n";
echo "user=".$cfg['username']."\n";
echo "pass=".$pwdInfo."\n\n";

try { DB::connection()->getPdo(); echo "PDO: OK\n"; }
catch (Throwable $e) { echo "PDO: KO - ".$e->getMessage()."\n"; }
