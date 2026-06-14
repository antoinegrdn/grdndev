<?php

namespace App\Services;

use App\Models\GameCharacter;
use App\Models\GatheringZone;
use App\Models\Race;
use App\Models\SaigneRitual;
use App\Models\SpecialRaceEvent;
use App\Models\SpecialRaceFlag;
use RuntimeException;

class SaigneService
{
    const GOLD_SACRIFICE  = 200;
    const COPPER_PER_GOLD = 10_000;
    const EPREUVE_SECONDS = 48 * 3600; // 172 800 s
    const SUCCESS_CHANCE  = 60;        // %

    const PV_LOSS_FLAG    = 'saigne_pv_loss_pct';
    const LAST_KILL_FLAG  = 'saigne_last_kill_date';
    const CAND_PAID_FLAG  = 'saigne_cand_paid';
    const WITN_PAID_FLAG  = 'saigne_witn_paid';

    // ─── RITUEL : PHASES ───────────────────────────────────────────────────────

    /** Crée le rituel (phase 0) si le personnage n'en a pas déjà un en cours */
    public function beginRitual(GameCharacter $character): SaigneRitual
    {
        if ($this->isSaigne($character)) {
            throw new RuntimeException('Vous êtes déjà Saigné.');
        }

        $existing = SaigneRitual::where('character_id', $character->id)->whereNull('completed_at')->first();
        if ($existing) {
            throw new RuntimeException('Un rituel est déjà en cours.');
        }

        return SaigneRitual::create(['character_id' => $character->id, 'phase' => 0]);
    }

    /** Phase 0 → 1 : lecture du grimoire (action solo) */
    public function readGrimoire(GameCharacter $character): void
    {
        $ritual = $this->requirePhase($character->id, 0);
        $ritual->forceFill(['phase' => 1])->save();
    }

    /**
     * Phase 1 : le candidat désigne un témoin Saigné.
     * Le rituel reste en phase 1 jusqu'à la confirmation du témoin.
     */
    public function setPacteWitness(GameCharacter $candidate, GameCharacter $witness): void
    {
        if (!$this->isSaigne($witness)) {
            throw new RuntimeException('Le témoin doit être un Saigné.');
        }
        if ($witness->id === $candidate->id) {
            throw new RuntimeException('Vous ne pouvez pas être votre propre témoin.');
        }

        $ritual = $this->requirePhase($candidate->id, 1);

        if ($ritual->witness_id) {
            throw new RuntimeException('Un témoin est déjà désigné pour ce rituel.');
        }

        $ritual->forceFill(['witness_id' => $witness->id])->save();
    }

    /** Phase 1 → 2 : le témoin confirme le pacte */
    public function confirmPacte(GameCharacter $witness): void
    {
        $ritual = SaigneRitual::where('witness_id', $witness->id)
            ->where('phase', 1)
            ->whereNotNull('witness_id')
            ->whereNull('completed_at')
            ->firstOrFail();

        $ritual->forceFill(['phase' => 2])->save();
    }

    /** Phase 2 : le candidat sacrifice 200 or */
    public function payOffering(GameCharacter $candidate): void
    {
        $ritual = $this->requirePhase($candidate->id, 2);

        if (SpecialRaceFlag::get($candidate->id, self::CAND_PAID_FLAG)) {
            throw new RuntimeException('Vous avez déjà sacrifié votre or.');
        }

        $this->deductGold($candidate, self::GOLD_SACRIFICE);
        SpecialRaceFlag::set($candidate->id, self::CAND_PAID_FLAG, '1');

        if ($ritual->witness_id && SpecialRaceFlag::get($ritual->witness_id, self::WITN_PAID_FLAG)) {
            $this->startEpreuve($ritual);
        }
    }

    /** Phase 2 : le témoin sacrifice 200 or */
    public function payWitnessOffering(GameCharacter $witness): void
    {
        $ritual = SaigneRitual::where('witness_id', $witness->id)
            ->where('phase', 2)
            ->whereNull('completed_at')
            ->firstOrFail();

        if (SpecialRaceFlag::get($witness->id, self::WITN_PAID_FLAG)) {
            throw new RuntimeException('Vous avez déjà sacrifié votre or.');
        }

        $this->deductGold($witness, self::GOLD_SACRIFICE);
        SpecialRaceFlag::set($witness->id, self::WITN_PAID_FLAG, '1');

        if (SpecialRaceFlag::get($ritual->character_id, self::CAND_PAID_FLAG)) {
            $this->startEpreuve($ritual);
        }
    }

    /**
     * Phase 3 : ajoute des secondes de présence dans la crypte.
     * À appeler depuis le tick de jeu quand le personnage est dans la zone.
     * Déclenche la transformation quand le seuil est atteint.
     */
    public function addZoneSeconds(GameCharacter $character, int $seconds): void
    {
        $ritual = $this->requirePhase($character->id, 3);

        $newTotal = $ritual->phase3_zone_seconds + $seconds;
        $ritual->forceFill(['phase3_zone_seconds' => $newTotal])->save();

        if ($newTotal >= self::EPREUVE_SECONDS) {
            $this->resolveEpreuve($character, $ritual);
        }
    }

    /** Vérifie si le personnage est dans une zone de type crypte */
    public function isInCrypteZone(GameCharacter $character): bool
    {
        $x = (float) ($character->precise_x ?? $character->x);
        $y = (float) ($character->precise_y ?? $character->y);

        return GatheringZone::where('code', 'like', 'crypte_%')
            ->get()
            ->contains(fn ($zone) =>
                hypot($x - (float) $zone->center_x_km, $y - (float) $zone->center_y_km) <= (float) $zone->radius_km
            );
    }

    // ─── SOIF DE SANG ──────────────────────────────────────────────────────────

    /**
     * Enregistre un meurtre de joueur par un Saigné (appelé par DeathService).
     * Ne tue pas la victime — DeathService s'en charge.
     */
    public function recordKill(GameCharacter $killer, GameCharacter $victim): void
    {
        if (!$this->isSaigne($killer)) return;
        SpecialRaceFlag::set($killer->id, self::LAST_KILL_FLAG, now()->toDateString());
    }

    public function hasKilledToday(GameCharacter $character): bool
    {
        return SpecialRaceFlag::get($character->id, self::LAST_KILL_FLAG) === now()->toDateString();
    }

    /**
     * Applique -1 % de PV max permanent sur un Saigné qui n'a pas tué.
     * À appeler par le scheduler quotidien.
     */
    public function applyThirstPenalty(GameCharacter $character): void
    {
        $current = (int) SpecialRaceFlag::get($character->id, self::PV_LOSS_FLAG, 0);
        $newLoss  = $current + 1;
        SpecialRaceFlag::set($character->id, self::PV_LOSS_FLAG, (string) $newLoss);

        SpecialRaceEvent::log(
            'saigne_thirst_penalty',
            $character,
            "{$character->name} n'a pas tué aujourd'hui. Perte PV max cumulée : {$newLoss}%.",
            false
        );

        if ($newLoss >= 100) {
            $this->permanentDeath($character);
        }
    }

    /** Retourne le % de PV max perdu de façon permanente */
    public function getPvLossPct(GameCharacter $character): int
    {
        return (int) SpecialRaceFlag::get($character->id, self::PV_LOSS_FLAG, 0);
    }

    // ─── ÉTAT / STATUT ─────────────────────────────────────────────────────────

    public function isSaigne(GameCharacter $character): bool
    {
        return ($character->race?->key ?? $character->load('race')->race?->key) === 'saigne';
    }

    public function getActiveRitual(GameCharacter $character): ?SaigneRitual
    {
        return SaigneRitual::where('character_id', $character->id)->whereNull('completed_at')->first();
    }

    /** Données de statut à renvoyer au frontend */
    public function statusForCharacter(GameCharacter $character): array
    {
        $ritual   = $this->getActiveRitual($character);
        $isSaigne = $this->isSaigne($character);

        return [
            'is_saigne'    => $isSaigne,
            'ritual'       => $ritual ? [
                'phase'        => $ritual->phase,
                'phase_label'  => $this->phaseLabel($ritual->phase),
                'witness_id'   => $ritual->witness_id,
                'progress_pct' => round($ritual->phase3Progress() * 100),
                'seconds_left' => max(0, self::EPREUVE_SECONDS - $ritual->phase3_zone_seconds),
                'cand_paid'    => (bool) SpecialRaceFlag::get($character->id, self::CAND_PAID_FLAG),
            ] : null,
            'pv_loss_pct'  => $isSaigne ? $this->getPvLossPct($character) : 0,
            'killed_today' => $isSaigne ? $this->hasKilledToday($character) : null,
        ];
    }

    // ─── PRIVÉ ─────────────────────────────────────────────────────────────────

    private function requirePhase(int $characterId, int $phase): SaigneRitual
    {
        $ritual = SaigneRitual::where('character_id', $characterId)
            ->where('phase', $phase)
            ->whereNull('completed_at')
            ->first();

        if (!$ritual) {
            throw new RuntimeException("Rituel introuvable à la phase {$phase}.");
        }

        return $ritual;
    }

    private function startEpreuve(SaigneRitual $ritual): void
    {
        $ritual->forceFill([
            'phase'               => 3,
            'phase3_started_at'   => now(),
            'phase3_zone_seconds' => 0,
        ])->save();

        // Nettoyer les flags de paiement
        SpecialRaceFlag::where('character_id', $ritual->character_id)->where('flag_key', self::CAND_PAID_FLAG)->delete();
        if ($ritual->witness_id) {
            SpecialRaceFlag::where('character_id', $ritual->witness_id)->where('flag_key', self::WITN_PAID_FLAG)->delete();
        }
    }

    private function resolveEpreuve(GameCharacter $character, SaigneRitual $ritual): void
    {
        $success = mt_rand(1, 100) <= self::SUCCESS_CHANCE;

        if ($success) {
            $this->applyTransformation($character);
            $ritual->forceFill(['phase' => 4, 'result' => 'success', 'completed_at' => now()])->save();
            SpecialRaceEvent::log('saigne_born', $character, "{$character->name} a rejoint les Saignés.", false);
        } else {
            $ritual->forceFill(['phase' => 4, 'result' => 'failed_corruption', 'completed_at' => now()])->save();
            SpecialRaceEvent::log('saigne_corruption', $character, "{$character->name} a échoué l'épreuve et a été corrompu.", false);
        }
    }

    private function applyTransformation(GameCharacter $character): void
    {
        $race = Race::where('key', 'saigne')->firstOrFail();
        $character->forceFill(['race_id' => $race->id])->save();
        $character->setRelation('race', $race);
    }

    private function permanentDeath(GameCharacter $character): void
    {
        $character->forceFill(['died_at' => now()])->save();
        SpecialRaceEvent::log('saigne_thirst_death', $character, "{$character->name} est mort consumé par la Soif.", false);
    }

    private function deductGold(GameCharacter $character, int $gold): void
    {
        app(MarketService::class)->spend($character, $gold * self::COPPER_PER_GOLD);
    }

    private function phaseLabel(int $phase): string
    {
        return match ($phase) {
            0 => 'grimoire',
            1 => 'pacte',
            2 => 'offrande',
            3 => 'épreuve',
            4 => 'terminé',
            default => 'inconnu',
        };
    }
}
