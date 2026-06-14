<?php

namespace App\Services;

use App\Models\CarteIdentite;
use App\Models\GameCharacter;
use App\Models\GatheringZone;
use App\Models\ObscurRitual;
use App\Models\Race;
use App\Models\SpecialRaceEvent;
use App\Models\SpecialRaceFlag;
use RuntimeException;

class ObscurService
{
    const GOLD_SACRIFICE  = 200;
    const COPPER_PER_GOLD = 10_000;
    const ALTAR_SECONDS   = 6 * 3600; // 21 600 s
    const MIN_PARTICIPANTS = 4;
    // Succès : 30–35 %, tirage entre les deux bornes
    const SUCCESS_MIN = 30;
    const SUCCESS_MAX = 35;

    // ─── INITIATION ────────────────────────────────────────────────────────────

    /**
     * Un personnage (initiateur) lance le rituel via une carte d'identité.
     * La carte doit être tenue par l'initiateur et non consommée.
     * La cible doit être morte ET ne pas avoir été abandonnée (user_id still set ou orphan récent).
     */
    public function initiateRitual(GameCharacter $initiator, CarteIdentite $carte): ObscurRitual
    {
        if ($carte->holder_character_id !== $initiator->id) {
            throw new RuntimeException('Vous ne détenez pas cette carte d\'identité.');
        }
        if ($carte->isConsumed()) {
            throw new RuntimeException('Cette carte d\'identité a déjà été utilisée dans un rituel.');
        }

        $target = GameCharacter::findOrFail($carte->dead_character_id);

        if (!$target->died_at) {
            throw new RuntimeException('Ce personnage n\'est pas mort.');
        }

        // Vérifier que la fenêtre de résurrection est toujours ouverte
        if ($target->died_at->lt(now()->subHours(\App\Services\DeathService::RESURRECTION_WINDOW_HOURS))) {
            throw new RuntimeException('La fenêtre de résurrection est expirée pour ce personnage.');
        }

        $existing = ObscurRitual::where('target_character_id', $target->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->first();
        if ($existing) {
            throw new RuntimeException('Un rituel est déjà en cours pour ce personnage.');
        }

        $ritual = ObscurRitual::create([
            'target_character_id'       => $target->id,
            'initiated_by_character_id' => $initiator->id,
            'participants'              => [],
            'started_at'                => now(),
            'status'                    => 'pending',
        ]);

        // Consommer la carte
        $carte->forceFill([
            'consumed_in_ritual_id' => $ritual->id,
            'consumed_at'           => now(),
        ])->save();

        // L'initiateur rejoint automatiquement
        $this->addParticipant($initiator, $ritual);

        return $ritual;
    }

    /**
     * Un personnage rejoint le rituel et paie 200 or.
     * Maximum autorisé : 8 participants (pour équilibre).
     */
    public function joinRitual(GameCharacter $participant, ObscurRitual $ritual): void
    {
        if ($ritual->status !== 'pending') {
            throw new RuntimeException('Ce rituel n\'accepte plus de participants.');
        }

        $participants = $ritual->participants ?? [];

        foreach ($participants as $p) {
            if ((int) $p['character_id'] === $participant->id) {
                throw new RuntimeException('Vous participez déjà à ce rituel.');
            }
        }

        if (count($participants) >= 8) {
            throw new RuntimeException('Le rituel a atteint son nombre maximum de participants.');
        }

        $this->addParticipant($participant, $ritual);
    }

    /**
     * Lance la phase d'épreuve si toutes les conditions sont remplies.
     * Conditions : MIN_PARTICIPANTS participants, au moins 1 Saigné, tous ont payé.
     */
    public function startEpreuve(ObscurRitual $ritual): void
    {
        $participants = $ritual->participants ?? [];

        if (count($participants) < self::MIN_PARTICIPANTS) {
            throw new RuntimeException('Il faut au moins ' . self::MIN_PARTICIPANTS . ' participants.');
        }

        if (!$this->hasSaigneParticipant($participants)) {
            throw new RuntimeException('Au moins un participant doit être Saigné.');
        }

        if (!$ritual->allGoldPaid()) {
            throw new RuntimeException('Tous les participants doivent avoir payé leur sacrifice.');
        }

        $ritual->forceFill(['status' => 'in_progress'])->save();
    }

    /**
     * Accumule des secondes de présence à l'autel.
     * Tous les participants doivent être présents (vérifié en amont par le tick).
     * Résout le rituel quand le seuil est atteint.
     */
    public function addZoneSeconds(ObscurRitual $ritual, int $seconds): void
    {
        if ($ritual->status !== 'in_progress') {
            throw new RuntimeException('Le rituel n\'est pas en phase d\'épreuve.');
        }

        $newTotal = $ritual->zone_seconds + $seconds;
        $ritual->forceFill(['zone_seconds' => $newTotal])->save();

        if ($newTotal >= self::ALTAR_SECONDS) {
            $this->resolveRitual($ritual);
        }
    }

    /** Vérifie si tous les participants sont dans une zone d'autel */
    public function allParticipantsAtAltar(ObscurRitual $ritual): bool
    {
        $participants = $ritual->participants ?? [];
        if (empty($participants)) return false;

        $altarZones = GatheringZone::where('code', 'like', 'autel_%')->get();
        if ($altarZones->isEmpty()) return false;

        foreach ($participants as $p) {
            $character = GameCharacter::find($p['character_id']);
            if (!$character) return false;

            $x = (float) ($character->precise_x ?? $character->x);
            $y = (float) ($character->precise_y ?? $character->y);

            $inZone = $altarZones->contains(fn ($zone) =>
                hypot($x - (float) $zone->center_x_km, $y - (float) $zone->center_y_km) <= (float) $zone->radius_km
            );

            if (!$inZone) return false;
        }

        return true;
    }

    /** Annule un rituel (conditions non remplies, abandon) */
    public function cancelRitual(ObscurRitual $ritual, string $reason = ''): void
    {
        $ritual->forceFill([
            'status'       => 'failed',
            'result_notes' => $reason ?: 'Rituel annulé.',
            'completed_at' => now(),
        ])->save();
    }

    // ─── STATUT ────────────────────────────────────────────────────────────────

    public function isObscurNe(GameCharacter $character): bool
    {
        return ($character->race?->key ?? $character->load('race')->race?->key) === 'obscur_ne';
    }

    public function getActiveRitual(GameCharacter $character): ?ObscurRitual
    {
        // Le personnage est initiateur OU participant
        $asTarget = ObscurRitual::where('target_character_id', $character->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->first();

        if ($asTarget) return $asTarget;

        // Cherche dans les participants JSON (moins efficace, usage limité)
        return ObscurRitual::whereIn('status', ['pending', 'in_progress'])
            ->get()
            ->first(function ($ritual) use ($character) {
                return collect($ritual->participants ?? [])->contains('character_id', $character->id);
            });
    }

    public function statusForRitual(ObscurRitual $ritual): array
    {
        return [
            'id'               => $ritual->id,
            'status'           => $ritual->status,
            'participant_count' => $ritual->participantCount(),
            'all_gold_paid'    => $ritual->allGoldPaid(),
            'zone_seconds'     => $ritual->zone_seconds,
            'seconds_needed'   => self::ALTAR_SECONDS,
            'progress_pct'     => round(min(1.0, $ritual->zone_seconds / self::ALTAR_SECONDS) * 100),
            'has_saigne'       => $this->hasSaigneParticipant($ritual->participants ?? []),
            'can_start'        => $this->canStart($ritual),
        ];
    }

    // ─── PRIVÉ ─────────────────────────────────────────────────────────────────

    private function addParticipant(GameCharacter $character, ObscurRitual $ritual): void
    {
        $this->deductGold($character, self::GOLD_SACRIFICE);

        $participants   = $ritual->participants ?? [];
        $participants[] = [
            'character_id' => $character->id,
            'name'         => $character->name,
            'is_saigne'    => app(SaigneService::class)->isSaigne($character),
            'gold_paid'    => true,
        ];

        $ritual->forceFill(['participants' => $participants])->save();
    }

    private function resolveRitual(ObscurRitual $ritual): void
    {
        $threshold = mt_rand(self::SUCCESS_MIN, self::SUCCESS_MAX);
        $roll      = mt_rand(1, 100);
        $success   = $roll <= $threshold;

        $target = GameCharacter::findOrFail($ritual->target_character_id);

        if ($success) {
            $this->applyTransformation($target);
            $ritual->forceFill([
                'status'       => 'success',
                'result_notes' => "Transformation réussie (jet {$roll}/{$threshold}).",
                'completed_at' => now(),
            ])->save();

            SpecialRaceEvent::log('obscur_born', $target, "{$target->name} est revenu en tant qu'Obscurs-né.", false);
        } else {
            $ritual->forceFill([
                'status'       => 'failed',
                'result_notes' => "Échec du rituel (jet {$roll}/{$threshold}). L'âme n'a pas répondu.",
                'completed_at' => now(),
            ])->save();

            SpecialRaceEvent::log('obscur_ritual_failed', $target, "Le rituel pour {$target->name} a échoué.", false);
        }
    }

    private function applyTransformation(GameCharacter $target): void
    {
        $race = Race::where('key', 'obscur_ne')->firstOrFail();
        $target->forceFill([
            'race_id' => $race->id,
            'died_at' => null,
        ])->save();
        $target->setRelation('race', $race);
    }

    private function hasSaigneParticipant(array $participants): bool
    {
        return collect($participants)->contains('is_saigne', true);
    }

    private function canStart(ObscurRitual $ritual): bool
    {
        $participants = $ritual->participants ?? [];

        return $ritual->status === 'pending'
            && count($participants) >= self::MIN_PARTICIPANTS
            && $this->hasSaigneParticipant($participants)
            && $ritual->allGoldPaid();
    }

    private function deductGold(GameCharacter $character, int $gold): void
    {
        app(MarketService::class)->spend($character, $gold * self::COPPER_PER_GOLD);
    }
}
