<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guild;
use App\Models\GuildGroup;
use App\Models\GuildJoinRequest;
use App\Models\GuildMember;
use App\Services\GuildService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class GuildController extends Controller
{
    public function __construct(private GuildService $guildService) {}

    public function show(Guild $guild): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        return response()->json($this->guildService->info($guild));
    }

    public function request(Request $request, Guild $guild): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        try {
            $joinRequest = $this->guildService->request($guild, $character);

            return response()->json(['message' => 'Demande envoyée.', 'status' => $joinRequest->status]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function acceptRequest(Guild $guild, GuildJoinRequest $joinRequest): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        try {
            $this->guildService->acceptRequest($joinRequest, $character);

            return response()->json(['message' => 'Membre accepté.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function refuseRequest(Guild $guild, GuildJoinRequest $joinRequest): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        try {
            $this->guildService->refuseRequest($joinRequest, $character);

            return response()->json(['message' => 'Demande refusée.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function createGroup(Request $request, Guild $guild): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        $data = $request->validate(['name' => 'required|string|max:64']);

        try {
            $group = $this->guildService->createGroup($guild, $character, $data['name']);

            return response()->json(['message' => 'Groupe créé.', 'group' => ['id' => $group->id, 'name' => $group->name]]);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function assignToGroup(Request $request, Guild $guild, GuildGroup $group): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        $data   = $request->validate(['member_id' => 'required|integer']);
        $member = GuildMember::findOrFail($data['member_id']);

        try {
            $this->guildService->assignToGroup($member, $group, $character);

            return response()->json(['message' => 'Membre assigné au groupe.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function removeFromGroup(Guild $guild, GuildGroup $group, GuildMember $member): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        try {
            $this->guildService->removeFromGroup($member, $character);

            return response()->json(['message' => 'Membre retiré du groupe.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function setGroupLeader(Guild $guild, GuildGroup $group, GuildMember $member): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        try {
            $this->guildService->setGroupLeader($member, $group, $character);

            return response()->json(['message' => 'Chef de groupe défini.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function kick(Guild $guild, GuildMember $member): JsonResponse
    {
        $character = auth()->user()->gameCharacter;
        if (! $character) {
            return response()->json(['error' => 'Personnage introuvable.'], 404);
        }

        try {
            $this->guildService->kick($member, $character);

            return response()->json(['message' => 'Membre expulsé.']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
