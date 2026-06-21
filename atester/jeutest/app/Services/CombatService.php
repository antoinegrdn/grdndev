<?php

namespace App\Services;

use App\Models\CombatLog;
use App\Models\GameCharacter;
use App\Models\Inventory;
use App\Models\MilitaryGroup;
use App\Models\Prisoner;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CombatService
{
    private const PRISONER_HOURS = 1;

    // ── Observation ───────────────────────────────────────────────────────

    public function observe(MilitaryGroup $group): array
    {
        $group->loadMissing(['members.character', 'leader', 'army']);
        $stats = $this->groupStats($group);

        return [
            'id'           => $group->id,
            'name'         => $group->name,
            'army_name'    => $group->army?->name,
            'leader_name'  => $group->leader?->name,
            'member_count' => $group->members->count(),
            'total_power'  => $stats['power'],
            'total_hp'     => $stats['hp'],
            'members'      => $group->members->map(fn ($m) => [
                'name' => $m->character?->name,
                'hp'   => $m->character?->health ?? 0,
            ])->values(),
        ];
    }

    // ── Déclenchement du combat ───────────────────────────────────────────

    public function engage(GameCharacter $attacker, MilitaryGroup $attackerGroup, MilitaryGroup $defenderGroup, string $actionType = 'engage'): array
    {
        if ((int) $attackerGroup->leader_character_id !== (int) $attacker->id) {
            throw new RuntimeException('Seul le chef du groupe peut lancer un combat.');
        }
        if ($attackerGroup->id === $defenderGroup->id) {
            throw new RuntimeException('Vous ne pouvez pas attaquer votre propre groupe.');
        }

        $existingCombat = CombatLog::where('status', 'active')
            ->where(fn ($q) => $q
                ->where('attacker_group_id', $attackerGroup->id)
                ->orWhere('defender_group_id', $attackerGroup->id)
            )->exists();

        if ($existingCombat) {
            throw new RuntimeException('Votre groupe est déjà engagé dans un combat.');
        }

        $log = CombatLog::create([
            'attacker_group_id' => $attackerGroup->id,
            'defender_group_id' => $defenderGroup->id,
            'winner'            => 'pending',
            'action_type'       => $actionType,
            'status'            => 'active',
            'round_count'       => 0,
            'next_round_at'     => now()->addHour(),
            'details'           => ['rounds' => []],
        ]);

        return [
            'combat_log_id' => $log->id,
            'message'       => "Combat engagé contre {$defenderGroup->name}. Premier round dans 1 heure.",
            'next_round_at' => $log->next_round_at->toISOString(),
        ];
    }

    public function ambush(GameCharacter $attacker, MilitaryGroup $attackerGroup, MilitaryGroup $defenderGroup): array
    {
        return $this->engage($attacker, $attackerGroup, $defenderGroup, 'ambush');
    }

    public function intercept(GameCharacter $attacker, MilitaryGroup $attackerGroup, MilitaryGroup $defenderGroup): array
    {
        return $this->engage($attacker, $attackerGroup, $defenderGroup, 'intercept');
    }

    // ── Résolution horaire des rounds ─────────────────────────────────────

    public function resolveRound(CombatLog $log): void
    {
        $atkGroup = $log->attackerGroup;
        $defGroup = $log->defenderGroup;

        if (! $atkGroup || ! $defGroup) {
            $log->forceFill(['status' => 'finished', 'winner' => 'cancelled'])->save();
            return;
        }

        $atkStats     = $this->groupStats($atkGroup);
        $defStats     = $this->groupStats($defGroup);
        $isFirstRound = $log->round_count === 0;
        $actionType   = $log->action_type;

        $dmgOnDef = (int) round($atkStats['power'] * (1 + mt_rand(-20, 20) / 100));
        $dmgOnAtk = (int) round($defStats['power'] * (1 + mt_rand(-20, 20) / 100));

        // Ambush: défenseur surpris, ne riposte pas au premier round
        if ($actionType === 'ambush' && $isFirstRound) {
            $dmgOnAtk = 0;
        }
        // Intercept: attaquant a l'initiative, +25% de puissance au premier round
        if ($actionType === 'intercept' && $isFirstRound) {
            $dmgOnDef = (int) round($dmgOnDef * 1.25);
        }

        $this->applyDamageToMembers($atkGroup, $dmgOnAtk);
        $this->applyDamageToMembers($defGroup, $dmgOnDef);

        $atkGroup->load('members.character');
        $defGroup->load('members.character');

        $atkAlive = $atkGroup->members->filter(fn ($m) => $m->character && ($m->character->health ?? 0) > 0)->count();
        $defAlive = $defGroup->members->filter(fn ($m) => $m->character && ($m->character->health ?? 0) > 0)->count();

        $roundData = [
            'round'     => $log->round_count + 1,
            'atk_dmg'   => $dmgOnDef,
            'def_dmg'   => $dmgOnAtk,
            'atk_alive' => $atkAlive,
            'def_alive' => $defAlive,
            'note'      => ($actionType === 'ambush' && $isFirstRound) ? 'Surprise — défenseur tétanisé'
                         : (($actionType === 'intercept' && $isFirstRound) ? 'Interception — initiative attaquant' : null),
        ];

        $details = $log->details ?? [];
        $details['rounds'][] = $roundData;

        $winner = null;
        if ($atkAlive <= 0 && $defAlive <= 0) {
            $winner = 'draw';
        } elseif ($atkAlive <= 0) {
            $winner = 'defender';
        } elseif ($defAlive <= 0) {
            $winner = 'attacker';
        }

        if ($winner !== null) {
            $details['winner'] = $winner;
            $log->forceFill([
                'status'        => 'finished',
                'winner'        => $winner,
                'round_count'   => $log->round_count + 1,
                'details'       => $details,
                'next_round_at' => null,
            ])->save();
            $this->applyConsequences($winner, $atkGroup, $defGroup, $log);
        } else {
            $log->forceFill([
                'round_count'   => $log->round_count + 1,
                'details'       => $details,
                'next_round_at' => now()->addHour(),
            ])->save();
        }
    }

    // ── Helpers privés ────────────────────────────────────────────────────

    private function applyDamageToMembers(MilitaryGroup $group, int $totalDamage): void
    {
        $group->loadMissing('members.character');
        $alive = $group->members->filter(fn ($m) => $m->character && ($m->character->health ?? 0) > 0);
        if ($alive->isEmpty() || $totalDamage <= 0) return;

        $dmgEach = (int) ceil($totalDamage / $alive->count());
        foreach ($alive as $member) {
            $c = $member->character;
            if (! $c) continue;
            $c->forceFill(['health' => max(0, ($c->health ?? 100) - $dmgEach)])->save();
        }
    }

    private function applyConsequences(string $winner, MilitaryGroup $atkGroup, MilitaryGroup $defGroup, CombatLog $log): void
    {
        if ($winner === 'draw') return;

        $loserGroup  = $winner === 'attacker' ? $defGroup : $atkGroup;
        $captorGroup = $winner === 'attacker' ? $atkGroup : $defGroup;
        $captorLeader = $captorGroup->leader;
        if (! $captorLeader) return;

        $inventoryService = app(InventoryService::class);
        $loserGroup->loadMissing(['members.character.inventory.item']);

        DB::transaction(function () use ($loserGroup, $captorLeader, $log, $inventoryService) {
            foreach ($loserGroup->members as $member) {
                $character = $member->character;
                if (! $character || $character->died_at) continue;

                // Transférer tout l'inventaire au chef vainqueur
                foreach ($character->inventory()->with('item')->get() as $stack) {
                    if (! $stack->item) continue;
                    $inventoryService->add($captorLeader, $stack->item, $stack->quantity, $stack->durability);
                }
                $character->inventory()->delete();

                // Prisonnier pendant 1 heure
                $alreadyCaptured = Prisoner::where('character_id', $character->id)
                    ->where('is_released', false)->exists();

                if (! $alreadyCaptured) {
                    Prisoner::create([
                        'character_id'        => $character->id,
                        'captor_character_id' => $captorLeader->id,
                        'combat_log_id'       => $log->id,
                        'release_at'          => now()->addHours(self::PRISONER_HOURS),
                        'is_released'         => false,
                        'equipment_looted'    => true,
                    ]);
                }
            }
        });
    }

    private function groupStats(MilitaryGroup $group): array
    {
        $group->loadMissing(['members.character.inventory.item']);
        $power = 0;
        $hp    = 0;

        foreach ($group->members as $m) {
            $c = $m->character;
            if (! $c || $c->died_at) continue;

            $stats   = $c->meta['stats'] ?? [];
            $force   = $stats['force']   ?? ($c->stats['force']   ?? 5);
            $agilite = $stats['agilite'] ?? ($c->stats['agilite'] ?? 5);

            // Ranged weapon → Agility, melee/none → Force
            $hasRanged = $c->inventory->contains(fn ($inv) =>
                $inv->item && (
                    str_contains(strtolower($inv->item->key), 'arc') ||
                    str_contains(strtolower($inv->item->key), 'arbalete')
                )
            );

            $power += $hasRanged ? ($agilite * 2) : ($force * 2);
            $hp    += max(0, $c->health ?? 100);
        }

        return ['power' => max(1, $power), 'hp' => max(0, $hp)];
    }
}
