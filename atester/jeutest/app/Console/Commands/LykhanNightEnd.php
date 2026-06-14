<?php

namespace App\Console\Commands;

use App\Services\LykhanService;
use Illuminate\Console\Command;

class LykhanNightEnd extends Command
{
    protected $signature = 'lykhan:night-end';

    protected $description = 'Apply night-end penalties to Noir Lykhans who did not hunt. Runs at 06:00.';

    public function handle(LykhanService $lykhan): int
    {
        $lykhan->applyNightEndPenalties();
        $this->info('Pénalités de fin de nuit Lykhan appliquées.');
        return 0;
    }
}
