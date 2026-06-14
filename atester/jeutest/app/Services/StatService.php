<?php

namespace App\Services;

use App\Models\CharacterCombatConfig;
use App\Models\CharacterStat;
use App\Models\GameCharacter;
use App\Models\Race;
use App\Models\SpecialRaceFlag;
use App\Services\LykhanService;
use Illuminate\Support\Collection;
use RuntimeException;

class StatService
{
    public const STAT_KEYS    = ['force', 'agilite', 'endurance', 'intelligence', 'charisme'];
    public const STAT_MIN     = 2;
    public const STAT_TOTAL_MAX = 30;
    public const DIRECTIONS   = ['up', 'hold', 'down'];

    // Labels affichés en UI
    public const STAT_LABELS = [
        'force'        => 'Force',
        'agilite'      => 'Agilité',
        'endurance'    => 'Endurance',
        'intelligence' => 'Intelligence',
        'charisme'     => 'Charisme',
    ];

    /** Initialise les stats d'un personnage depuis les bases de sa race */
    public function initForRace(GameCharacter $character, Race $race): void
    {
        foreach ($race->baseStats() as $key => $value) {
            CharacterStat::updateOrCreate(
                ['character_id' => $character->id, 'stat_key' => $key],
                ['value' => $value, 'xp' => 0, 'direction' => 'hold']
            );
        }

        CharacterCombatConfig::firstOrCreate(
            ['character_id' => $character->id],
            ['position' => 'centre', 'posture' => 'equilibree']
        );

        $character->forceFill(['race_id' => $race->id])->save();
    }

    /** Retourne les 5 stats avec valeur, XP, direction et seuil */
    public function getStats(GameCharacter $character): Collection
    {
        $rows = CharacterStat::where('character_id', $character->id)
            ->whereIn('stat_key', self::STAT_KEYS)
            ->get()
            ->keyBy('stat_key');

        return collect(self::STAT_KEYS)->map(function (string $key) use ($rows) {
            $row   = $rows->get($key);
            $value = $row?->value ?? self::STAT_MIN;
            $xp    = $row?->xp ?? 0;

            return [
                'key'       => $key,
                'label'     => self::STAT_LABELS[$key],
                'value'     => $value,
                'xp'        => $xp,
                'xp_needed' => $this->xpThreshold($value),
                'direction' => $row?->direction ?? 'hold',
            ];
        });
    }

    /** Valeur d'une stat spécifique */
    public function getValue(GameCharacter $character, string $statKey): int
    {
        return CharacterStat::where('character_id', $character->id)
            ->where('stat_key', $statKey)
            ->value('value') ?? self::STAT_MIN;
    }

    /** Somme totale des 5 stats */
    public function totalPoints(GameCharacter $character): int
    {
        return CharacterStat::where('character_id', $character->id)
            ->whereIn('stat_key', self::STAT_KEYS)
            ->sum('value');
    }

    /**
     * Ajoute de l'XP à une stat.
     * Applique le multiplicateur racial si applicable.
     * Déclenche la progression si le seuil est atteint.
     */
    public function addXp(GameCharacter $character, string $statKey, int $amount): void
    {
        if (! in_array($statKey, self::STAT_KEYS, true)) {
            return;
        }

        $stat = CharacterStat::where('character_id', $character->id)
            ->where('stat_key', $statKey)
            ->first();

        if (! $stat) {
            return; // personnage sans race encore sélectionnée
        }

        if ($stat->direction === 'down' || $stat->direction === 'hold') {
            return; // stat verrouillée ou en descente : pas d'XP
        }

        // Bonus racial : Humain +10% sur toutes les stats
        $traits = $character->race?->racial_traits ?? [];
        if ($traits['adaptation'] ?? false) {
            $amount = (int) ceil($amount * 1.10);
        }

        $stat->xp += $amount;

        if ($stat->xp >= $this->xpThreshold($stat->value)) {
            $this->tryLevelUp($character, $stat);
        } else {
            $stat->save();
        }
    }

    /** Définit la direction ↑/=/↓ d'une stat */
    public function setDirection(GameCharacter $character, string $statKey, string $direction): void
    {
        if (! in_array($statKey, self::STAT_KEYS, true)) {
            throw new RuntimeException('Statistique invalide.');
        }
        if (! in_array($direction, self::DIRECTIONS, true)) {
            throw new RuntimeException('Direction invalide (up / hold / down).');
        }

        $stat = CharacterStat::where('character_id', $character->id)
            ->where('stat_key', $statKey)
            ->first();

        if (! $stat) {
            throw new RuntimeException('Stats non initialisées. Sélectionnez d\'abord une race.');
        }

        if ($direction === 'down' && $stat->value <= self::STAT_MIN) {
            throw new RuntimeException('Cette stat est déjà au minimum, elle ne peut pas descendre.');
        }

        $stat->forceFill(['direction' => $direction])->save();
    }

    /** XP requis pour passer de value à value+1 : 100 × value² */
    public function xpThreshold(int $value): int
    {
        return 100 * ($value ** 2);
    }

    /**
     * Valeurs dérivées calculées depuis les stats.
     * Applique les bonus raciaux passifs.
     */
    public function computedValues(GameCharacter $character): array
    {
        $rows   = CharacterStat::where('character_id', $character->id)
            ->whereIn('stat_key', self::STAT_KEYS)
            ->get()
            ->keyBy('stat_key');

        $for = (int) ($rows['force']?->value        ?? self::STAT_MIN);
        $agi = (int) ($rows['agilite']?->value      ?? self::STAT_MIN);
        $end = (int) ($rows['endurance']?->value    ?? self::STAT_MIN);
        $int = (int) ($rows['intelligence']?->value ?? self::STAT_MIN);
        $cha = (int) ($rows['charisme']?->value     ?? self::STAT_MIN);

        $traits = $character->race?->racial_traits ?? [];
        $raceKey = $character->race?->key;

        // Elfe : sens_aiguises → +1 détection et discrétion
        $agiBonusStealth = ($traits['sens_aiguises'] ?? false) ? 1 : 0;

        // Humain : leadership_naturel → charisme +1 pour la taille de groupe
        $chaBonusGroup = ($traits['leadership_naturel'] ?? false) ? 1 : 0;

        // Nain : frappe_lourde → +1 dégât physique si Force >= 8
        $forBonusDamage = (($traits['frappe_lourde'] ?? false) && $for >= 8) ? 1 : 0;

        // Nain : peau_de_pierre → -1 dégât reçu
        $damageReduction = ($traits['peau_de_pierre'] ?? false) ? 1 : 0;

        // Saigné : carapace_de_sang → PV max +30 %
        $pvMultiplier = ($traits['carapace_de_sang'] ?? false) ? 1.30 : 1.0;

        // Saigné : soif_de_sang → dégradation permanente PV max
        $pvLossPct = 0;
        if ($raceKey === 'saigne') {
            $pvLossPct = (int) SpecialRaceFlag::get($character->id, 'saigne_pv_loss_pct', 0);
        }

        $baseMaxHealth = (int) floor($end / 2) * 4;
        $maxHealth     = (int) floor($baseMaxHealth * $pvMultiplier * (1 - $pvLossPct / 100));

        // Saigné : magie_du_sang → dégâts magiques ×3
        $magicDamage = (int) floor($int / 2);
        if ($traits['magie_du_sang'] ?? false) {
            $magicDamage *= 3;
        }

        // Saigné : sens_occultes → détecte les races spéciales à 2 km
        $detectionRange = ($traits['sens_occultes'] ?? false) ? 2.0 : null;

        // Lykhan : bonus de transformation (overlay sur la race de base)
        $lykhan  = app(LykhanService::class);
        $lykhanBonus = $lykhan->activeBonus($character);
        $meleeBonus  = $lykhanBonus['melee']; // %
        $lykhanHpBonus = $lykhanBonus['hp'];  // %

        // Lykhan Noir : débuff diurne (-20% stats si applicable)
        $noirDebuff = ($lykhan->getType($character) === 'noir' && $lykhan->hasDayDebuff($character)) ? 0.80 : 1.0;

        // Lykhan Blanc : perte HP permanente par les transformations
        $blancHpLoss = ($lykhan->getType($character) === 'blanc')
            ? (1 - $lykhan->getBlancHpLossPct($character) / 100)
            : 1.0;

        // Application des bonus/malus Lykhan sur la santé
        $maxHealth = (int) floor($maxHealth * (1 + $lykhanHpBonus / 100) * $blancHpLoss * $noirDebuff);

        return [
            'max_health'        => $maxHealth,
            'pv_loss_pct'       => $pvLossPct,
            'physical_damage'   => (int) floor(((int) floor($for / 2) + $forBonusDamage) * (1 + $meleeBonus / 100) * $noirDebuff),
            'carry_capacity'    => 10 + (int) floor($for / 2) * 2,
            'speed_kmh'         => 3 + (int) floor($agi / 2),
            'stealth'           => (int) floor(($agi + $agiBonusStealth) / 2),
            'detection'         => (int) floor(($agi + $agiBonusStealth) / 2),
            'detection_range_km' => $detectionRange,
            'ranged_damage'     => (int) floor($agi / 2),
            'magic_damage'      => $magicDamage,
            'xp_bonus_pct'      => (int) floor($int / 2),
            'group_size_bonus'  => (int) floor(($cha + $chaBonusGroup) / 2) * 2,
            'damage_reduction'  => $damageReduction,
            'total_points'      => $for + $agi + $end + $int + $cha,
        ];
    }

    /** Retourne les races disponibles pour la création de personnage */
    public function availableRaces(): array
    {
        return Race::whereIn('key', ['humain', 'elfe', 'nain'])
            ->get()
            ->map(fn (Race $r) => [
                'key'           => $r->key,
                'name'          => $r->name,
                'description'   => $r->description,
                'lore'          => $r->lore,
                'base_stats'    => $r->baseStats(),
                'racial_traits' => $r->racial_traits ?? [],
            ])
            ->all();
    }

    /** Tente de faire monter la stat d'un niveau. Gère la mécanique de descente si total = 30 */
    private function tryLevelUp(GameCharacter $character, CharacterStat $stat): void
    {
        $total = $this->totalPoints($character);

        if ($total < self::STAT_TOTAL_MAX) {
            // On a de la place : montée directe
            $stat->forceFill(['value' => $stat->value + 1, 'xp' => 0])->save();
            return;
        }

        // Total = 30 : trouver une stat ↓ à descendre
        $downStat = CharacterStat::where('character_id', $character->id)
            ->where('direction', 'down')
            ->where('stat_key', '!=', $stat->stat_key)
            ->where('value', '>', self::STAT_MIN)
            ->orderByDesc('value') // descend la plus haute en premier
            ->first();

        if (! $downStat) {
            // Aucune stat disponible pour descendre → on garde l'XP accumulé, on attend
            $stat->save();
            return;
        }

        // Montée + descente simultanées
        $stat->forceFill(['value' => $stat->value + 1, 'xp' => 0])->save();
        $downStat->forceFill(['value' => $downStat->value - 1, 'xp' => 0])->save();

        // Si la stat descendue atteint le minimum → la passer en hold automatiquement
        if ($downStat->fresh()->value <= self::STAT_MIN) {
            $downStat->forceFill(['direction' => 'hold'])->save();
        }
    }
}
