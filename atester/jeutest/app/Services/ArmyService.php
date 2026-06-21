<?php

namespace App\Services;

use App\Models\Army;
use App\Models\ArmyMember;
use App\Models\GameCharacter;
use App\Models\MilitaryGroup;
use App\Models\MilitaryGroupMember;
use App\Models\MilitaryInvitation;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ArmyService
{
    public const RANKS = ['general', 'officer', 'soldier'];

    // ── Armées ────────────────────────────────────────────────────────────

    public function createArmy(GameCharacter $character, string $name, ?int $cityId = null): Army
    {
        if ($this->armyMemberOf($character)) {
            throw new RuntimeException('Vous êtes déjà membre d\'une armée.');
        }

        return DB::transaction(function () use ($character, $name, $cityId) {
            $army = Army::create([
                'name'               => $name,
                'created_by_user_id' => $character->user_id,
                'city_id'            => $cityId,
            ]);

            ArmyMember::create([
                'army_id'      => $army->id,
                'character_id' => $character->id,
                'rank'         => 'general',
            ]);

            return $army->fresh('members');
        });
    }

    public function leaveArmy(GameCharacter $character): void
    {
        $member = ArmyMember::where('character_id', $character->id)->first();
        if (! $member) throw new RuntimeException('Vous n\'êtes pas dans une armée.');

        if ($member->rank === 'general') {
            $othersCount = ArmyMember::where('army_id', $member->army_id)
                ->where('character_id', '!=', $character->id)->count();
            if ($othersCount > 0) {
                throw new RuntimeException('Transférez le commandement avant de quitter l\'armée.');
            }
            $member->army->delete();
        } else {
            $member->delete();
            MilitaryGroupMember::where('character_id', $character->id)
                ->whereHas('group', fn ($q) => $q->where('army_id', $member->army_id))
                ->delete();
        }
    }

    public function inviteToArmy(GameCharacter $inviter, GameCharacter $target, Army $army): MilitaryInvitation
    {
        $inviterMember = ArmyMember::where('army_id', $army->id)
            ->where('character_id', $inviter->id)->first();

        if (! $inviterMember || ! in_array($inviterMember->rank, ['general', 'officer'], true)) {
            throw new RuntimeException('Seuls le général et les officiers peuvent inviter.');
        }

        if (ArmyMember::where('army_id', $army->id)->where('character_id', $target->id)->exists()) {
            throw new RuntimeException("{$target->name} est déjà dans l'armée.");
        }

        if (MilitaryInvitation::where('type', 'army')->where('target_id', $army->id)
            ->where('character_id', $target->id)->where('status', 'pending')->exists()) {
            throw new RuntimeException('Invitation déjà envoyée.');
        }

        return MilitaryInvitation::create([
            'type'                    => 'army',
            'target_id'               => $army->id,
            'character_id'            => $target->id,
            'invited_by_character_id' => $inviter->id,
            'status'                  => 'pending',
        ]);
    }

    public function transferCommand(GameCharacter $general, GameCharacter $target, Army $army): void
    {
        $genMember = ArmyMember::where('army_id', $army->id)->where('character_id', $general->id)->first();
        if (! $genMember || $genMember->rank !== 'general') {
            throw new RuntimeException('Vous n\'êtes pas général de cette armée.');
        }

        $targetMember = ArmyMember::where('army_id', $army->id)->where('character_id', $target->id)->first();
        if (! $targetMember) throw new RuntimeException("{$target->name} n'est pas dans l'armée.");

        DB::transaction(function () use ($genMember, $targetMember) {
            $genMember->forceFill(['rank' => 'soldier'])->save();
            $targetMember->forceFill(['rank' => 'general'])->save();
        });
    }

    public function promoteToOfficer(GameCharacter $general, GameCharacter $target, Army $army): void
    {
        $genMember = ArmyMember::where('army_id', $army->id)->where('character_id', $general->id)->first();
        if (! $genMember || $genMember->rank !== 'general') {
            throw new RuntimeException('Seul le général peut promouvoir des officiers.');
        }

        $targetMember = ArmyMember::where('army_id', $army->id)->where('character_id', $target->id)->first();
        if (! $targetMember) throw new RuntimeException("{$target->name} n'est pas dans l'armée.");

        $targetMember->forceFill(['rank' => 'officer'])->save();
    }

    // ── Groupes ───────────────────────────────────────────────────────────

    public function createGroup(GameCharacter $character, string $name, ?int $armyId = null): MilitaryGroup
    {
        if ($this->groupMemberOf($character)) {
            throw new RuntimeException('Vous êtes déjà chef ou membre d\'un groupe.');
        }

        return DB::transaction(function () use ($character, $name, $armyId) {
            $group = MilitaryGroup::create([
                'army_id'             => $armyId,
                'leader_character_id' => $character->id,
                'name'                => $name,
            ]);

            MilitaryGroupMember::create([
                'group_id'      => $group->id,
                'character_id'  => $character->id,
                'follow_leader' => false,
            ]);

            return $group->fresh('members.character');
        });
    }

    public function leaveGroup(GameCharacter $character): void
    {
        $membership = MilitaryGroupMember::where('character_id', $character->id)->first();
        if (! $membership) throw new RuntimeException('Vous n\'êtes pas dans un groupe.');

        $group = $membership->group;
        if ((int) $group->leader_character_id === (int) $character->id) {
            $othersCount = MilitaryGroupMember::where('group_id', $group->id)
                ->where('character_id', '!=', $character->id)->count();
            if ($othersCount > 0) {
                throw new RuntimeException('Transférez la direction du groupe avant de quitter.');
            }
            $group->delete();
        } else {
            $membership->delete();
        }
    }

    public function inviteToGroup(GameCharacter $leader, GameCharacter $target, MilitaryGroup $group): MilitaryInvitation
    {
        if ((int) $group->leader_character_id !== (int) $leader->id) {
            throw new RuntimeException('Seul le chef du groupe peut inviter.');
        }

        if (MilitaryGroupMember::where('group_id', $group->id)->where('character_id', $target->id)->exists()) {
            throw new RuntimeException("{$target->name} est déjà dans le groupe.");
        }

        if (MilitaryInvitation::where('type', 'group')->where('target_id', $group->id)
            ->where('character_id', $target->id)->where('status', 'pending')->exists()) {
            throw new RuntimeException('Invitation déjà envoyée.');
        }

        return MilitaryInvitation::create([
            'type'                    => 'group',
            'target_id'               => $group->id,
            'character_id'            => $target->id,
            'invited_by_character_id' => $leader->id,
            'status'                  => 'pending',
        ]);
    }

    public function acceptInvitation(GameCharacter $character, MilitaryInvitation $invitation): void
    {
        if ((int) $invitation->character_id !== (int) $character->id) {
            throw new RuntimeException('Cette invitation ne vous est pas destinée.');
        }
        if ($invitation->status !== 'pending') {
            throw new RuntimeException('Cette invitation a déjà été traitée.');
        }

        DB::transaction(function () use ($character, $invitation) {
            $invitation->forceFill(['status' => 'accepted'])->save();

            if ($invitation->type === 'army') {
                if (ArmyMember::where('character_id', $character->id)->exists()) {
                    throw new RuntimeException('Vous êtes déjà dans une armée.');
                }
                ArmyMember::create([
                    'army_id'      => $invitation->target_id,
                    'character_id' => $character->id,
                    'rank'         => 'soldier',
                ]);
            } else {
                if (MilitaryGroupMember::where('character_id', $character->id)->exists()) {
                    throw new RuntimeException('Vous êtes déjà dans un groupe.');
                }
                MilitaryGroupMember::create([
                    'group_id'      => $invitation->target_id,
                    'character_id'  => $character->id,
                    'follow_leader' => false,
                ]);
            }
        });
    }

    public function declineInvitation(GameCharacter $character, MilitaryInvitation $invitation): void
    {
        if ((int) $invitation->character_id !== (int) $character->id) {
            throw new RuntimeException('Cette invitation ne vous est pas destinée.');
        }
        $invitation->forceFill(['status' => 'declined'])->save();
    }

    public function toggleFollow(GameCharacter $character, MilitaryGroup $group): bool
    {
        $member = MilitaryGroupMember::where('group_id', $group->id)
            ->where('character_id', $character->id)->first();

        if (! $member) throw new RuntimeException('Vous n\'êtes pas membre de ce groupe.');
        if ((int) $group->leader_character_id === (int) $character->id) {
            throw new RuntimeException('Le chef ne peut pas se suivre lui-même.');
        }

        $newValue = ! $member->follow_leader;
        $member->forceFill(['follow_leader' => $newValue])->save();
        return $newValue;
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    public function armyMemberOf(GameCharacter $character): ?ArmyMember
    {
        return ArmyMember::where('character_id', $character->id)->with('army')->first();
    }

    public function groupMemberOf(GameCharacter $character): ?MilitaryGroupMember
    {
        return MilitaryGroupMember::where('character_id', $character->id)->with('group')->first();
    }

    public function pendingInvitations(GameCharacter $character): \Illuminate\Database\Eloquent\Collection
    {
        return MilitaryInvitation::where('character_id', $character->id)
            ->where('status', 'pending')
            ->with('invitedBy')
            ->get();
    }

    public function armyPayload(Army $army, GameCharacter $viewer): array
    {
        $army->loadMissing(['members.character', 'groups.members.character', 'groups.leader']);
        $viewerMember = $army->members->firstWhere('character_id', $viewer->id);

        return [
            'id'      => $army->id,
            'name'    => $army->name,
            'rank'    => $viewerMember?->rank,
            'members' => $army->members->map(fn ($m) => [
                'character_id'   => $m->character_id,
                'character_name' => $m->character?->name,
                'rank'           => $m->rank,
            ])->values(),
            'groups' => $army->groups->map(fn ($g) => $this->groupPayload($g, $viewer))->values(),
        ];
    }

    public function groupPayload(MilitaryGroup $group, GameCharacter $viewer): array
    {
        $group->loadMissing(['members.character', 'leader']);
        $viewerMember = $group->members->firstWhere('character_id', $viewer->id);
        $isLeader     = (int) $group->leader_character_id === (int) $viewer->id;

        return [
            'id'          => $group->id,
            'name'        => $group->name,
            'is_leader'   => $isLeader,
            'follow'      => $viewerMember?->follow_leader ?? false,
            'leader_name' => $group->leader?->name,
            'members'     => $group->members->map(fn ($m) => [
                'character_id'   => $m->character_id,
                'character_name' => $m->character?->name,
                'follow_leader'  => $m->follow_leader,
            ])->values(),
        ];
    }
}
