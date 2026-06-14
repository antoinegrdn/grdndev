<?php

namespace App\Console\Commands;

use App\Models\GameCharacter;
use App\Services\GatheringService;
use App\Services\MiningService;
use App\Services\MovementService;
use Illuminate\Console\Command;

class GameTick extends Command
{
    protected $signature = 'game:tick {--chunk=100 : Number of characters processed per batch}';

    protected $description = 'Advance game state for all characters, including offline players.';

    public function handle(MovementService $movement, GatheringService $gathering, MiningService $mining): int
    {
        $processed = 0;
        $chunkSize = max(1, (int) $this->option('chunk'));

        GameCharacter::query()
            ->orderBy('id')
            ->chunkById($chunkSize, function ($characters) use ($movement, $gathering, $mining, &$processed): void {
                foreach ($characters as $character) {
                    $movement->completeIfArrived($character);
                    $gathering->completeReadyActions($character->fresh());
                    $mining->completeReadyActions($character->fresh());
                    $processed++;
                }
            });

        $this->info("Game tick processed {$processed} characters.");

        return self::SUCCESS;
    }
}
