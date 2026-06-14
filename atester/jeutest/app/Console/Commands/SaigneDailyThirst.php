<?php

namespace App\Console\Commands;

use App\Models\GameCharacter;
use App\Models\Race;
use App\Services\SaigneService;
use Illuminate\Console\Command;

class SaigneDailyThirst extends Command
{
    protected $signature = 'saigne:daily-thirst';

    protected $description = 'Apply -1% PV max permanent to Saignés who did not kill today.';

    public function handle(SaigneService $saigne): int
    {
        $saigneRace = Race::where('key', 'saigne')->first();
        if (!$saigneRace) {
            $this->info('Aucune race Saigné trouvée.');
            return 0;
        }

        $count = 0;

        GameCharacter::where('race_id', $saigneRace->id)
            ->whereNull('died_at')
            ->chunkById(100, function ($characters) use ($saigne, &$count) {
                foreach ($characters as $character) {
                    if (!$saigne->hasKilledToday($character)) {
                        $saigne->applyThirstPenalty($character);
                        $count++;
                    }
                }
            });

        $this->info("Soif de sang traitée : {$count} Saignés pénalisés.");
        return 0;
    }
}
