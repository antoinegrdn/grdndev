<?php
chdir(__DIR__ . '/..');
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

foreach (['config:clear','cache:clear','route:clear','view:clear'] as $cmd) {
  $kernel->call($cmd);
  echo $cmd . " => " . trim($kernel->output()) . "<br>";
}
echo "Done";
