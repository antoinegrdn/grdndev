<?php

namespace App\Console\Commands;

use App\Models\CombatLog;
use App\Services\CombatService;
use Illuminate\Console\Command;

class ResolveCombatRounds extends Command
{
    protected $signature = 'combat:resolve-rounds';
    protected $description = 'Résout les rounds de combat en attente (toutes les heures)';

    public function handle(CombatService $combatService): void
    {
        $active = CombatLog::where('status', 'active')
            ->where('next_round_at', '<=', now())
            ->with(['attackerGroup.members.character', 'defenderGroup.members.character'])
            ->get();

        foreach ($active as $log) {
            try {
                $combatService->resolveRound($log);
                $this->info("Round {$log->round_count} résolu — combat #{$log->id}");
            } catch (\Throwable $e) {
                $this->error("Erreur combat #{$log->id}: {$e->getMessage()}");
            }
        }

        if ($active->isEmpty()) {
            $this->info('Aucun combat actif à résoudre.');
        }
    }
}
