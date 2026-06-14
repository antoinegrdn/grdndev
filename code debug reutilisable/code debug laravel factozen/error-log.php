<?php
// TEMP — supprimez après usage
declare(strict_types=1);
header('Content-Type: text/plain; charset=utf-8');

$log = __DIR__ . '/../storage/logs/laravel.log';
if (!file_exists($log)) { echo "Pas de fichier log."; exit; }

$lines = array_slice(file($log), -200); // dernières 200 lignes
echo implode('', $lines);
