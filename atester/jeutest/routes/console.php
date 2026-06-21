<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('game:tick')->everyMinute()->withoutOverlapping();

// Résolution des rounds de combat militaire (1 round = 1 heure)
Schedule::command('combat:resolve-rounds')->hourly()->withoutOverlapping();

// Vérifie chaque Saigné à minuit : s'il n'a pas tué aujourd'hui → -1% PV max permanent
Schedule::command('saigne:daily-thirst')->dailyAt('00:00')->withoutOverlapping();

// Pénalités Lykhan Noir au lever du jour (06h00 = fin de nuit)
Schedule::command('lykhan:night-end')->dailyAt('06:00')->withoutOverlapping();
