<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $fillable = [
        'user_id', 'hero_name', 'role',
        'level', 'xp', 'xp_next_level',
        'hp', 'hp_max', 'mana', 'mana_max',
        'force', 'agilite', 'intelligence', 'dexterite', 'charisme', 'sagesse',
    ];

    public static array $roles = [
        'guerrier' => [
            'name'   => 'Guerrier',
            'icon'   => '⚔️',
            'color'  => '#c03030',
            'desc'   => 'Maître du combat, gardien du foyer',
            'irl'    => 'Salle de sport, musculation',
            'stats'  => ['force'=>10,'agilite'=>5,'intelligence'=>3,'dexterite'=>5,'charisme'=>4,'sagesse'=>3],
            'hp_max' => 130, 'mana_max' => 40,
            'spells' => ['Frappe Puissante','Cri de Guerre','Bouclier de Fer','Charge'],
        ],
        'rodeur' => [
            'name'   => 'Rôdeur',
            'icon'   => '🏹',
            'color'  => '#3a7018',
            'desc'   => 'Explorateur agile, maître de la nature',
            'irl'    => 'Course, vélo, randonnée',
            'stats'  => ['force'=>5,'agilite'=>10,'intelligence'=>4,'dexterite'=>7,'charisme'=>4,'sagesse'=>4],
            'hp_max' => 100, 'mana_max' => 50,
            'spells' => ['Tir de Précision','Furtivité','Pistage','Piège'],
        ],
        'mage' => [
            'name'   => 'Mage',
            'icon'   => '🔮',
            'color'  => '#4040c0',
            'desc'   => 'Maître des arcanes, savant du royaume',
            'irl'    => 'Lecture, apprentissage, devoirs',
            'stats'  => ['force'=>3,'agilite'=>4,'intelligence'=>10,'dexterite'=>5,'charisme'=>5,'sagesse'=>7],
            'hp_max' => 80, 'mana_max' => 100,
            'spells' => ['Boule de Feu','Bouclier Arcanique','Téléportation','Vision Mystique'],
        ],
        'artisan' => [
            'name'   => 'Artisan',
            'icon'   => '🔨',
            'color'  => '#8b5010',
            'desc'   => 'Bâtisseur, créateur, maître du craft',
            'irl'    => 'Bricolage, tâches manuelles, cuisine',
            'stats'  => ['force'=>6,'agilite'=>6,'intelligence'=>5,'dexterite'=>10,'charisme'=>4,'sagesse'=>5],
            'hp_max' => 110, 'mana_max' => 60,
            'spells' => ['Forger','Renforcer','Réparer','Piège Mécanique'],
        ],
        'marchand' => [
            'name'   => 'Marchand',
            'icon'   => '💰',
            'color'  => '#a07800',
            'desc'   => 'Maître du commerce et des ressources',
            'irl'    => 'Gestion du budget, épargne',
            'stats'  => ['force'=>4,'agilite'=>4,'intelligence'=>6,'dexterite'=>5,'charisme'=>10,'sagesse'=>5],
            'hp_max' => 90, 'mana_max' => 70,
            'spells' => ['Négociation','Réseau','Corruption','Commerce'],
        ],
        'pretre' => [
            'name'   => 'Prêtre',
            'icon'   => '✨',
            'color'  => '#806000',
            'desc'   => 'Guérisseur, soutien de la guilde',
            'irl'    => 'Sommeil, bien-être, cuisine saine',
            'stats'  => ['force'=>3,'agilite'=>4,'intelligence'=>5,'dexterite'=>4,'charisme'=>6,'sagesse'=>10],
            'hp_max' => 90, 'mana_max' => 90,
            'spells' => ['Soin','Bénédiction','Résurrection','Purification'],
        ],
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRoleDataAttribute(): array
    {
        return self::$roles[$this->role] ?? [];
    }

    public function getRoleNameAttribute(): string
    {
        return self::$roles[$this->role]['name'] ?? $this->role;
    }

    public function getRoleIconAttribute(): string
    {
        return self::$roles[$this->role]['icon'] ?? '?';
    }

    public function getHpPercentAttribute(): int
    {
        return $this->hp_max > 0 ? (int) round($this->hp / $this->hp_max * 100) : 0;
    }

    public function getManaPercentAttribute(): int
    {
        return $this->mana_max > 0 ? (int) round($this->mana / $this->mana_max * 100) : 0;
    }

    public function getXpPercentAttribute(): int
    {
        return $this->xp_next_level > 0 ? (int) round($this->xp / $this->xp_next_level * 100) : 0;
    }

    public function addXp(int $amount): void
    {
        $this->xp += $amount;
        while ($this->xp >= $this->xp_next_level) {
            $this->xp -= $this->xp_next_level;
            $this->level++;
            $this->xp_next_level = (int) round($this->xp_next_level * 1.5);
            $this->hp_max += 10;
            $this->mana_max += 5;
            $this->hp = $this->hp_max;
            $this->mana = $this->mana_max;
        }
        $this->save();
    }
}
