<?php

namespace App\Services;

use App\Models\CharacterStat;
use App\Models\GameCharacter;
use App\Models\SpecialRaceEvent;
use App\Models\SpecialRaceFlag;
use RuntimeException;

class LykhanService
{
    // Probabilité d'avoir le gène à la création (%)
    const GENE_CHANCE_PCT = 15;

    // Nuit réelle : 22h00 – 05h59 (heure serveur)
    const NIGHT_START = 22;
    const NIGHT_END   = 6;

    // Coût permanent par transformation pour le Blanc (% PV max)
    const BLANC_HP_COST_PCT = 3;

    // Nombre de nuits sans kill avant perte de stat permanente (Noir)
    const NOIR_STREAK_THRESHOLD = 3;

    // Bonus par type [melee_pct, hp_pct]
    const BONUSES = [
        'gris'  => ['melee' => 10, 'hp' => 10],
        'blanc' => ['melee' => 20, 'hp' => 20],
        'noir'  => ['melee' => 35, 'hp' => 25],
    ];

    // Morsure
    const BITE_CHANCE_PCT     = 1;   // % de chance par attaque
    const BITE_RESOLVE_HOURS  = 24;  // durée avant résolution
    const BITE_TRANSFORM_PCT  = 20;  // % de chance de transformation (vs mort)

    // Flags
    const FLAG_GENE           = 'lykhan_gene';
    const FLAG_TYPE           = 'lykhan_type';
    const FLAG_PENDING_CHOICE = 'lykhan_pending_type_choice';
    const FLAG_MANUAL_ACTIVE  = 'lykhan_manual_transformed';
    const FLAG_BLANC_HP_LOSS  = 'lykhan_blanc_hp_loss_pct';
    const FLAG_LAST_KILL_NIGHT= 'lykhan_last_kill_night';
    const FLAG_NO_KILL_STREAK = 'lykhan_no_kill_streak';
    const FLAG_DAY_DEBUFF     = 'lykhan_day_debuff_until';
    const FLAG_BITTEN_AT      = 'lykhan_bitten_at';
    const FLAG_BITTEN_BY      = 'lykhan_bitten_by';

    // ─── GÈNE ──────────────────────────────────────────────────────────────────

    public function hasGene(GameCharacter $character): bool
    {
        return (bool) SpecialRaceFlag::get($character->id, self::FLAG_GENE);
    }

    /** Assigne le gène aléatoirement à la création (15% de chance) */
    public function rollGeneAtCreation(GameCharacter $character): void
    {
        if (mt_rand(1, 100) <= self::GENE_CHANCE_PCT) {
            SpecialRaceFlag::set($character->id, self::FLAG_GENE, '1');
        }
    }

    // ─── TYPE & STATUT ─────────────────────────────────────────────────────────

    public function getType(GameCharacter $character): ?string
    {
        return SpecialRaceFlag::get($character->id, self::FLAG_TYPE) ?: null;
    }

    public function isLykhan(GameCharacter $character): bool
    {
        return $this->hasGene($character) && $this->getType($character) !== null;
    }

    public function hasPendingChoice(GameCharacter $character): bool
    {
        return (bool) SpecialRaceFlag::get($character->id, self::FLAG_PENDING_CHOICE);
    }

    /**
     * Appelé quand un personnage porteur du gène commet son premier meurtre.
     * Met en attente le choix de type.
     */
    public function onFirstKill(GameCharacter $killer): void
    {
        if (!$this->hasGene($killer) || $this->getType($killer) !== null) {
            return; // déjà Lykhan ou pas de gène
        }

        SpecialRaceFlag::set($killer->id, self::FLAG_PENDING_CHOICE, '1');
        SpecialRaceEvent::log('lykhan_awakening', $killer, "{$killer->name} a senti quelque chose s'éveiller en lui.", false);
    }

    /**
     * Le joueur choisit son type après le premier meurtre.
     */
    public function chooseType(GameCharacter $character, string $type): void
    {
        if (!in_array($type, ['gris', 'blanc', 'noir'], true)) {
            throw new RuntimeException('Type Lykhan invalide.');
        }
        if (!$this->hasPendingChoice($character)) {
            throw new RuntimeException('Aucun choix de type en attente.');
        }

        SpecialRaceFlag::set($character->id, self::FLAG_TYPE, $type);
        SpecialRaceFlag::where('character_id', $character->id)->where('flag_key', self::FLAG_PENDING_CHOICE)->delete();

        SpecialRaceEvent::log(
            'lykhan_born',
            $character,
            "{$character->name} est devenu un Lykhan {$type}.",
            false
        );
    }

    // ─── CYCLE NUIT ────────────────────────────────────────────────────────────

    /** Nuit = 22h00 – 05h59 heure serveur */
    public static function isNight(): bool
    {
        $hour = now()->hour;
        return $hour >= self::NIGHT_START || $hour < self::NIGHT_END;
    }

    /** Identifiant unique d'une nuit : date du soir de début (YYYY-MM-DD) */
    public static function currentNightKey(): string
    {
        $now = now();
        // Si on est entre 00h et 06h, la nuit a commencé la veille
        if ($now->hour < self::NIGHT_END) {
            return $now->subDay()->toDateString();
        }
        return $now->toDateString();
    }

    // ─── TRANSFORMATION ────────────────────────────────────────────────────────

    /**
     * Règles de transformation :
     * - Blanc  : manuel uniquement (jamais forcé)
     * - Gris   : manuel + 50% forcé la nuit (déterministe : seed perso × date)
     * - Noir   : manuel + forcé toute la nuit (100%)
     * Le flag manuel permet à tous de déclencher/stopper hors de ces règles.
     */
    public function isTransformed(GameCharacter $character): bool
    {
        if (!$this->isLykhan($character)) return false;

        // Flag manuel actif → transformé peu importe l'heure
        if (SpecialRaceFlag::get($character->id, self::FLAG_MANUAL_ACTIVE)) {
            return true;
        }

        $type = $this->getType($character);

        return match ($type) {
            'blanc' => false,                                      // Blanc : manuel uniquement
            'noir'  => self::isNight(),                            // Noir  : forcé la nuit
            'gris'  => self::isNight() && $this->grisIsForced($character), // Gris : 50% la nuit
            default => false,
        };
    }

    /**
     * Détermine si le Gris est forcé cette nuit (déterministe : même résultat toute la nuit).
     * Utilise un hash de l'ID du personnage + la date de nuit.
     */
    public function grisIsForced(GameCharacter $character): bool
    {
        $seed = abs(crc32($character->id . '_' . self::currentNightKey()));
        return ($seed % 100) < 50;
    }

    /**
     * Retourne les multiplicateurs actifs pendant la transformation.
     */
    public function activeBonus(GameCharacter $character): array
    {
        if (!$this->isTransformed($character)) {
            return ['melee' => 0, 'hp' => 0];
        }

        return self::BONUSES[$this->getType($character)] ?? ['melee' => 0, 'hp' => 0];
    }

    /**
     * Déclenche manuellement la transformation (tous types).
     * Pour le Blanc : pas de vérification horaire.
     */
    public function startTransformation(GameCharacter $character): void
    {
        if (!$this->isLykhan($character)) {
            throw new RuntimeException('Vous n\'êtes pas Lykhan.');
        }
        if ($this->isTransformed($character)) {
            throw new RuntimeException('Vous êtes déjà transformé.');
        }

        SpecialRaceFlag::set($character->id, self::FLAG_MANUAL_ACTIVE, '1');
    }

    /**
     * Met fin à la transformation manuelle.
     * Pour le Blanc : applique le coût en PV max permanent.
     */
    public function endTransformation(GameCharacter $character): void
    {
        if (!$this->isLykhan($character)) {
            throw new RuntimeException('Vous n\'êtes pas Lykhan.');
        }

        SpecialRaceFlag::where('character_id', $character->id)
            ->where('flag_key', self::FLAG_MANUAL_ACTIVE)
            ->delete();

        // Coût Blanc uniquement : -3% PV max permanent par transformation
        if ($this->getType($character) === 'blanc') {
            $current = (int) SpecialRaceFlag::get($character->id, self::FLAG_BLANC_HP_LOSS, 0);
            SpecialRaceFlag::set($character->id, self::FLAG_BLANC_HP_LOSS, (string) ($current + self::BLANC_HP_COST_PCT));
        }
    }

    public function getBlancHpLossPct(GameCharacter $character): int
    {
        return (int) SpecialRaceFlag::get($character->id, self::FLAG_BLANC_HP_LOSS, 0);
    }

    // ─── NOIR : CHASSE & PÉNALITÉS ─────────────────────────────────────────────

    public function recordNightKill(GameCharacter $character): void
    {
        if ($this->getType($character) !== 'noir') return;
        SpecialRaceFlag::set($character->id, self::FLAG_LAST_KILL_NIGHT, self::currentNightKey());
        // Kill réussi → reset le streak
        SpecialRaceFlag::set($character->id, self::FLAG_NO_KILL_STREAK, '0');
    }

    public function hasKilledThisNight(GameCharacter $character): bool
    {
        return SpecialRaceFlag::get($character->id, self::FLAG_LAST_KILL_NIGHT) === self::currentNightKey();
    }

    public function getNoKillStreak(GameCharacter $character): int
    {
        return (int) SpecialRaceFlag::get($character->id, self::FLAG_NO_KILL_STREAK, 0);
    }

    /**
     * Débuff diurne : -20% stats jusqu'à la prochaine nuit.
     * Appliqué dans computedValues() si l'horodatage est dans le futur.
     */
    public function hasDayDebuff(GameCharacter $character): bool
    {
        $until = SpecialRaceFlag::get($character->id, self::FLAG_DAY_DEBUFF);
        return $until && now()->lt(\Carbon\Carbon::parse($until));
    }

    /**
     * Applique les pénalités de fin de nuit aux Noirs qui n'ont pas chassé.
     * Appelé par le scheduler à 06h00.
     */
    public function applyNightEndPenalties(): void
    {
        $noirLykhans = $this->getAllNoir();

        foreach ($noirLykhans as $character) {
            if ($this->hasKilledThisNight($character)) {
                continue;
            }

            // Débuff diurne (-20% stats jusqu'à 22h)
            $nextNight = now()->setTime(self::NIGHT_START, 0, 0);
            if ($nextNight->isPast()) {
                $nextNight->addDay();
            }
            SpecialRaceFlag::set($character->id, self::FLAG_DAY_DEBUFF, $nextNight->toIso8601String());

            // Incrémenter le streak
            $streak = $this->getNoKillStreak($character) + 1;
            SpecialRaceFlag::set($character->id, self::FLAG_NO_KILL_STREAK, (string) $streak);

            SpecialRaceEvent::log('noir_no_kill', $character, "{$character->name} n'a pas chassé cette nuit. Manque : nuit {$streak}.", false);

            // Après NOIR_STREAK_THRESHOLD nuits sans kill → -1 stat permanente
            if ($streak >= self::NOIR_STREAK_THRESHOLD) {
                $this->applyPermanentStatLoss($character);
                SpecialRaceFlag::set($character->id, self::FLAG_NO_KILL_STREAK, '0'); // reset après pénalité
            }
        }
    }

    // ─── MORSURE ───────────────────────────────────────────────────────────────

    /**
     * Tentative de morsure lors d'une attaque Lykhan.
     * 1% de chance. Résolution 24h après : 80% mort / 20% éveil Lykhan.
     */
    public function tryBite(GameCharacter $attacker, GameCharacter $victim): bool
    {
        if (!$this->isLykhan($attacker)) return false;
        if ($this->isBitten($victim)) return false;
        if (mt_rand(1, 100) > self::BITE_CHANCE_PCT) return false;

        SpecialRaceFlag::set($victim->id, self::FLAG_BITTEN_AT, now()->toIso8601String());
        SpecialRaceFlag::set($victim->id, self::FLAG_BITTEN_BY, $attacker->name);

        SpecialRaceEvent::log('lykhan_bite', $victim, "{$victim->name} a été mordu par {$attacker->name}. La fièvre monte...", false);
        return true;
    }

    public function isBitten(GameCharacter $character): bool
    {
        return (bool) SpecialRaceFlag::get($character->id, self::FLAG_BITTEN_AT);
    }

    public function getBiteData(GameCharacter $character): ?array
    {
        $at = SpecialRaceFlag::get($character->id, self::FLAG_BITTEN_AT);
        if (!$at) return null;

        $resolvesAt = \Carbon\Carbon::parse($at)->addHours(self::BITE_RESOLVE_HOURS);
        return [
            'bitten_at'   => $at,
            'bitten_by'   => SpecialRaceFlag::get($character->id, self::FLAG_BITTEN_BY) ?? 'inconnu',
            'resolves_at' => $resolvesAt->toIso8601String(),
        ];
    }

    /**
     * Vérifie si une morsure doit être résolue (24h écoulées) et agit en conséquence.
     * Appelé à chaque chargement du state. Retourne 'transform', 'death' ou null.
     */
    public function checkAndResolveBite(GameCharacter $character): ?string
    {
        $at = SpecialRaceFlag::get($character->id, self::FLAG_BITTEN_AT);
        if (!$at) return null;

        if (now()->lt(\Carbon\Carbon::parse($at)->addHours(self::BITE_RESOLVE_HOURS))) {
            return null;
        }

        SpecialRaceFlag::where('character_id', $character->id)
            ->whereIn('flag_key', [self::FLAG_BITTEN_AT, self::FLAG_BITTEN_BY])
            ->delete();

        if (mt_rand(1, 100) <= self::BITE_TRANSFORM_PCT) {
            SpecialRaceFlag::set($character->id, self::FLAG_GENE, '1');
            SpecialRaceFlag::set($character->id, self::FLAG_PENDING_CHOICE, '1');
            SpecialRaceEvent::log('lykhan_bite_transform', $character, "{$character->name} a survécu à la morsure et s'éveille en Lykhan.", false);
            return 'transform';
        }

        app(DeathService::class)->killCharacter($character);
        SpecialRaceEvent::log('lykhan_bite_death', $character, "{$character->name} n'a pas survécu à la morsure Lykhan.", false);
        return 'death';
    }

    // ─── STATUT COMPLET ────────────────────────────────────────────────────────

    public function statusForCharacter(GameCharacter $character): array
    {
        $hasGene = $this->hasGene($character);
        $isLykhan = $this->isLykhan($character);
        $type = $this->getType($character);
        $transformed = $isLykhan ? $this->isTransformed($character) : false;

        return [
            'has_gene'       => $hasGene,
            'is_lykhan'      => $isLykhan,
            'type'           => $type,
            'pending_choice' => $hasGene && !$isLykhan ? $this->hasPendingChoice($character) : false,
            'is_transformed' => $transformed,
            'is_night'       => self::isNight(),
            'bonus'          => $transformed ? $this->activeBonus($character) : null,

            // Blanc
            'blanc_hp_loss_pct' => ($type === 'blanc') ? $this->getBlancHpLossPct($character) : null,

            // Noir
            'killed_this_night' => ($type === 'noir') ? $this->hasKilledThisNight($character) : null,
            'no_kill_streak'    => ($type === 'noir') ? $this->getNoKillStreak($character) : null,
            'day_debuff'        => ($type === 'noir') ? $this->hasDayDebuff($character) : null,

            // Morsure
            'morsure'           => $this->getBiteData($character),
        ];
    }

    // ─── PRIVÉ ─────────────────────────────────────────────────────────────────

    private function getAllNoir(): \Illuminate\Support\Collection
    {
        return \App\Models\SpecialRaceFlag::where('flag_key', self::FLAG_TYPE)
            ->where('value', 'noir')
            ->get()
            ->map(fn ($flag) => GameCharacter::find($flag->character_id))
            ->filter();
    }

    private function applyPermanentStatLoss(GameCharacter $character): void
    {
        $stats = CharacterStat::where('character_id', $character->id)
            ->where('value', '>', 2) // ne descend pas sous le minimum
            ->inRandomOrder()
            ->first();

        if (!$stats) return;

        $stats->decrement('value');

        SpecialRaceEvent::log(
            'noir_stat_loss',
            $character,
            "{$character->name} perd 1 point de {$stats->stat_key} définitivement (faim de sang).",
            false
        );
    }
}
