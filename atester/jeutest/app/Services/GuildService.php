<?php

namespace App\Services;

use App\Models\City;
use App\Models\GameCharacter;
use App\Models\Guild;
use App\Models\GuildGroup;
use App\Models\GuildJoinRequest;
use App\Models\GuildMember;
use RuntimeException;
use App\Services\StatService;

class GuildService
{
    private const MAX_GROUPS_BY_LEVEL = [
        'Camp'     => 1,
        'Hameau'   => 2,
        'Village'  => 4,
        'Ville'    => 7,
        'Cite'     => 12,
        'Capitale' => 20,
    ];

    public function createForCity(City $city, GameCharacter $mayor): Guild
    {
        if ($city->guild()->exists()) {
            throw new RuntimeException('Cette ville a deja une guilde.');
        }

        $guild = Guild::create([
            'city_id'                  => $city->id,
            'name'                     => 'Guilde de '.$city->name,
            'banner_color'             => '#6b7280',
            'guild_master_character_id' => $mayor->id,
        ]);

        GuildMember::create([
            'guild_id'     => $guild->id,
            'character_id' => $mayor->id,
            'rank'         => 'guild_master',
        ]);

        return $guild;
    }

    public function request(Guild $guild, GameCharacter $character): GuildJoinRequest
    {
        if ($guild->members()->where('character_id', $character->id)->exists()) {
            throw new RuntimeException('Vous etes deja membre de cette guilde.');
        }

        $existing = GuildJoinRequest::where('guild_id', $guild->id)
            ->where('character_id', $character->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'pending') {
                throw new RuntimeException('Vous avez deja une demande en attente.');
            }
            // Reouvre si refusé
            $existing->forceFill(['status' => 'pending', 'message' => null])->save();

            return $existing;
        }

        return GuildJoinRequest::create([
            'guild_id'     => $guild->id,
            'character_id' => $character->id,
            'status'       => 'pending',
        ]);
    }

    public function acceptRequest(GuildJoinRequest $joinRequest, GameCharacter $mayor): GuildMember
    {
        $this->assertMayor($joinRequest->guild, $mayor);

        if ($joinRequest->status !== 'pending') {
            throw new RuntimeException('Cette demande n\'est plus en attente.');
        }

        $joinRequest->forceFill(['status' => 'accepted'])->save();

        $member = GuildMember::firstOrCreate([
            'guild_id'     => $joinRequest->guild_id,
            'character_id' => $joinRequest->character_id,
        ], ['rank' => 'member']);

        app(StatService::class)->addXp($mayor, 'charisme', 150);

        return $member;
    }

    public function refuseRequest(GuildJoinRequest $joinRequest, GameCharacter $mayor): void
    {
        $this->assertMayor($joinRequest->guild, $mayor);

        if ($joinRequest->status !== 'pending') {
            throw new RuntimeException('Cette demande n\'est plus en attente.');
        }

        $joinRequest->forceFill(['status' => 'refused'])->save();
    }

    public function createGroup(Guild $guild, GameCharacter $mayor, string $name): GuildGroup
    {
        $this->assertMayor($guild, $mayor);

        $currentCount = $guild->groups()->count();
        $maxGroups    = $this->maxGroups($guild);

        if ($currentCount >= $maxGroups) {
            throw new RuntimeException("Limite de groupes atteinte ({$maxGroups}) pour le niveau de cette ville.");
        }

        return GuildGroup::create([
            'guild_id' => $guild->id,
            'name'     => $name,
            'max_size' => $this->maxGroupSize($mayor),
        ]);
    }

    public function assignToGroup(GuildMember $member, GuildGroup $group, GameCharacter $mayor): void
    {
        $this->assertMayor($group->guild, $mayor);

        if ($group->guild_id !== $member->guild_id) {
            throw new RuntimeException('Ce membre n\'appartient pas a la meme guilde.');
        }

        $currentSize = $group->members()->count();
        if ($currentSize >= $group->max_size) {
            throw new RuntimeException("Ce groupe est plein ({$group->max_size} membres max).");
        }

        $member->forceFill(['group_id' => $group->id])->save();
    }

    public function removeFromGroup(GuildMember $member, GameCharacter $mayor): void
    {
        $this->assertMayor($member->guild, $mayor);
        $member->forceFill(['group_id' => null, 'rank' => 'member'])->save();
    }

    public function kick(GuildMember $member, GameCharacter $mayor): void
    {
        $this->assertMayor($member->guild, $mayor);

        if ($member->rank === 'guild_master') {
            throw new RuntimeException('Impossible d\'expulser le chef de guilde.');
        }

        $member->delete();
    }

    public function setGroupLeader(GuildMember $member, GuildGroup $group, GameCharacter $mayor): void
    {
        $this->assertMayor($group->guild, $mayor);

        if ($member->group_id !== $group->id) {
            throw new RuntimeException('Ce membre n\'est pas dans ce groupe.');
        }

        // Retire l'ancien chef
        GuildMember::where('guild_id', $group->guild_id)
            ->where('group_id', $group->id)
            ->where('rank', 'group_leader')
            ->update(['rank' => 'member']);

        $member->forceFill(['rank' => 'group_leader'])->save();
        $group->forceFill(['leader_character_id' => $member->character_id])->save();
    }

    public function maxGroups(Guild $guild): int
    {
        $level = $guild->city?->level ?? 'Camp';

        return self::MAX_GROUPS_BY_LEVEL[$level] ?? 1;
    }

    public function maxGroupSize(GameCharacter $leader): int
    {
        $charisme = app(StatService::class)->getValue($leader, 'charisme');

        return 5 + ($charisme * 2);
    }

    public function memberFor(GameCharacter $character): ?GuildMember
    {
        return GuildMember::with(['guild.city', 'group'])
            ->where('character_id', $character->id)
            ->first();
    }

    public function guildForCity(City $city): ?Guild
    {
        return $city->guild;
    }

    public function info(Guild $guild): array
    {
        $guild->load([
            'city',
            'guildMaster',
            'groups.leader',
            'groups.members.character',
            'joinRequests' => fn ($q) => $q->where('status', 'pending')->with('character'),
        ]);

        return [
            'id'           => $guild->id,
            'name'         => $guild->name,
            'banner_color' => $guild->banner_color,
            'city_name'    => $guild->city?->name,
            'city_level'   => $guild->city?->level ?? 'Camp',
            'max_groups'   => $this->maxGroups($guild),
            'guild_master' => ['id' => $guild->guildMaster?->id, 'name' => $guild->guildMaster?->name],
            'groups'       => $guild->groups->map(fn (GuildGroup $g) => [
                'id'       => $g->id,
                'name'     => $g->name,
                'max_size' => $g->max_size,
                'leader'   => $g->leader ? ['id' => $g->leader->id, 'name' => $g->leader->name] : null,
                'members'  => $g->members->map(fn (GuildMember $m) => [
                    'id'           => $m->id,
                    'character_id' => $m->character_id,
                    'name'         => $m->character?->name,
                    'rank'         => $m->rank,
                ])->values(),
            ])->values(),
            'ungrouped_members' => $guild->members()->whereNull('group_id')->with('character')->get()->map(fn (GuildMember $m) => [
                'id'           => $m->id,
                'character_id' => $m->character_id,
                'name'         => $m->character?->name,
                'rank'         => $m->rank,
            ])->values(),
            'pending_requests' => $guild->joinRequests->map(fn (GuildJoinRequest $r) => [
                'id'   => $r->id,
                'name' => $r->character?->name,
            ])->values(),
        ];
    }

    private function assertMayor(Guild $guild, GameCharacter $character): void
    {
        if ($guild->guild_master_character_id !== $character->id) {
            throw new RuntimeException('Seul le chef de guilde peut effectuer cette action.');
        }
    }
}
