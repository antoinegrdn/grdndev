<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Claim;
use App\Models\ClaimParcel;
use App\Models\GameCharacter;
use App\Models\MapTile;
use App\Models\Movement;
use App\Models\Profession;
use App\Models\Recipe;
use App\Models\Trade;
use App\Models\Army;
use App\Models\MilitaryGroup;
use App\Models\MilitaryInvitation;
use App\Models\Prisoner;
use App\Services\ArmyService;
use App\Services\CombatService;
use App\Services\PrisonerService;
use App\Services\BuildingService;
use App\Services\BuildingStorageService;
use App\Services\CharacterService;
use App\Services\ClaimService;
use App\Services\CraftingService;
use App\Services\GatheringService;
use App\Services\GuildService;
use App\Services\MarketService;
use App\Services\StatService;
use App\Services\MiningService;
use App\Services\MovementService;
use App\Services\MapColorResourceService;
use App\Services\ProfessionSelectionService;
use App\Services\ProgressionService;
use App\Services\WorldGeneratorService;
use App\Services\DeathService;
use App\Services\LykhanService;
use App\Services\ZoneService;
use App\Models\GroundLoot;
use App\Models\GuildMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class GameApiController extends Controller
{
    public function state(Request $request): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        app(MovementService::class)->completeIfArrived($character);
        $gathering = app(GatheringService::class);
        $completedGathering = $gathering->completeReadyActions($character);
        $completedMining = app(MiningService::class)->completeReadyActions($character);
        $activeMining = app(MiningService::class)->activeFor($character);
        $character = $character->fresh(['inventory.item', 'skills.profession', 'city', 'race']);
        $activeGathering = $gathering->activeFor($character);
        $gatheringResult = $completedGathering ?: $gathering->consumeResult($character);
        if ($completedGathering) {
            $gathering->consumeResult($character);
        }
        $mapResources = app(MapColorResourceService::class);
        $positionX = (float) ($character->precise_x ?? $character->x);
        $positionY = (float) ($character->precise_y ?? $character->y);
        $currentTile = app(WorldGeneratorService::class)->tile((int) floor($positionX), (int) floor($positionY));
        $currentBiome = $mapResources->biomeFor($positionX, $positionY, $currentTile);
        $buildingService = app(BuildingService::class);
        $nearbyBuildings = collect($buildingService->nearbyBuildings($character));
        $nearbyBuildingKeys = $nearbyBuildings
            ->map(fn (Building $building) => $building->key ?? $building->building_type)
            ->filter()
            ->unique()
            ->values();
        $professionSelection = app(ProfessionSelectionService::class);
        $selectedProfessionKeys = $professionSelection->selectedKeys($character);
        $inventoryByKey = $character->inventory->groupBy(fn ($stack) => $stack->item->key)
            ->map(fn ($stacks) => $stacks->sum('quantity'));

        $professionSelectionLocked = $professionSelection->isLocked($character);

        return response()->json([
            'character' => $character,
            'movement' => Movement::where('character_id', $character->id)->whereNull('completed_at')->latest()->first(),
            'mining_action'       => $activeMining ? [
                'id'                   => $activeMining->id,
                'type'                 => $activeMining->type,
                'started_at'           => $activeMining->started_at?->toISOString(),
                'ends_at'              => $activeMining->ends_at?->toISOString(),
                'zone'                 => $activeMining->zone ? [
                    'resource_type'     => $activeMining->zone->resource_type,
                    'quantite_restante' => $activeMining->zone->quantite_restante,
                    'quantite_totale'   => $activeMining->zone->quantite_totale,
                ] : null,
                'search_resource_type' => $activeMining->search_resource_type,
            ] : null,
            'mining_result'       => $completedMining?->result,
            'mining_message'      => $completedMining?->result_message,
            'nearby_mining_zones' => app(MiningService::class)->nearbyZones($character),
            'gathering_action' => $activeGathering,
            'gathering_result' => $gatheringResult,
            'nearby_buildings' => $nearbyBuildings->map(fn (Building $building) => [
                'id' => $building->id,
                'key' => $building->key ?? $building->building_type,
                'name' => $building->name,
                'distance_m' => (int) round($buildingService->distanceToBuilding($positionX, $positionY, $building) * 1000),
            ])->values(),
            'profession_selection' => [
                'locked' => $professionSelectionLocked,
                'selected' => $selectedProfessionKeys,
                'max' => ProfessionSelectionService::MAX_SELECTED,
            ],
            'current_terrain' => [
                'x' => (int) floor($positionX),
                'y' => (int) floor($positionY),
                'biome' => $currentBiome['key'],
                'biome_label' => $currentBiome['label'],
                'quality' => $currentTile->resource_quality,
                'resources' => collect($mapResources->resourcesAt($positionX, $positionY, $currentTile))
                    ->filter(fn ($r) => $r['profession_key'] === null || ! $professionSelectionLocked || $selectedProfessionKeys->contains($r['profession_key']))
                    ->values()
                    ->all(),
            ],
            'inventory' => $character->inventory->map(fn ($stack) => [
                'id' => $stack->id,
                'item' => $stack->item->name,
                'key' => $stack->item->key,
                'type' => $stack->item->type,
                'quantity' => $stack->quantity,
                'durability' => $stack->durability,
                'weight' => $stack->item->weight,
            ]),
            'skills' => $character->skills->map(fn ($skill) => [
                'key' => $skill->profession->key,
                'name' => $skill->profession->name,
                'tree' => $skill->profession->tree,
                'level' => $skill->level,
                'xp' => $skill->xp,
                'next_level_xp' => max(50, $skill->level * 50),
                'specialized' => $skill->specialized,
                'selected' => $skill->selected_at !== null,
            ])->filter(fn ($skill) => $skill['selected'] && $this->visibleProfessionKey($skill['key']))->values(),
            'profession_tree' => $this->professionTree($professionSelectionLocked ? $selectedProfessionKeys->all() : null),
            'recipes' => Recipe::with(['ingredients.item', 'resultItem', 'profession'])->get()->map(fn ($recipe) => [
                'key' => $recipe->key,
                'name' => $recipe->name,
                'type' => $recipe->type,
                'profession_key' => $recipe->profession?->key,
                'profession' => $recipe->profession?->name,
                'result' => $recipe->resultItem?->name ?? $recipe->result_building_key,
                'seconds' => $recipe->craft_seconds,
                'required_level' => $recipe->required_level,
                'station_key' => $recipe->station_key,
                'station_available' => ! $recipe->station_key || $nearbyBuildingKeys->contains($recipe->station_key),
                'profession_selected' => ! $recipe->profession || $selectedProfessionKeys->contains($recipe->profession->key),
                'level_available' => ! $recipe->profession || app(ProgressionService::class)->level($character, $recipe->profession->key) >= $recipe->required_level,
                'ingredients_available' => $recipe->ingredients->every(fn ($ingredient) => ($inventoryByKey[$ingredient->item->key] ?? 0) >= $ingredient->quantity),
                'ingredients' => $recipe->ingredients->map(fn ($ingredient) => [
                    'key' => $ingredient->item->key,
                    'item' => $ingredient->item->name,
                    'quantity' => $ingredient->quantity,
                ]),
            ]),
            'buildings' => Building::with(['city.guild'])
                ->whereBetween('x', [$character->x - 12, $character->x + 12])
                ->whereBetween('y', [$character->y - 12, $character->y + 12])
                ->get()
                ->map(fn (Building $building) => $this->buildingPayload($building, $request->user()->id)),
            'claims' => Claim::with(['owner', 'buildings'])
                ->whereBetween('x', [$character->x - 40, $character->x + 40])
                ->whereBetween('y', [$character->y - 40, $character->y + 40])
                ->get()
                ->map(fn (Claim $claim) => app(ClaimService::class)->payload($claim, $request->user()->id, app(CharacterService::class)->firstOrCreateFor($request->user())->id)),
            'nearby_zones'       => app(ZoneService::class)->nearbyFor($character),
            'wallet_copper'      => app(MarketService::class)->totalCopper($character),
            'nearby_characters'  => $this->nearbyCharacters($character, $positionX, $positionY),
            'guild'              => $this->guildPayload($character),
            'military'           => $this->militaryPayload($character),
            'needs_setup'        => $character->race_id === null,
            'stats'              => $character->race_id ? app(StatService::class)->getStats($character) : null,
            'computed_stats'     => $character->race_id ? app(StatService::class)->computedValues($character) : null,
            'race'               => $character->race,
            'is_dead'            => $character->died_at !== null,
            'died_at'            => $character->died_at?->toDateTimeString(),
            'held_cartes'        => app(DeathService::class)->getHeldCartes($character)->map(fn ($c) => [
                'id'                  => $c->id,
                'dead_character_name' => $c->dead_character_name,
                'dead_character_race' => $c->dead_character_race,
                'held_since'          => $c->held_since?->toDateTimeString(),
            ])->values(),
            'lykhan'             => (function() use ($character) {
                $svc = app(LykhanService::class);
                $svc->checkAndResolveBite($character);
                $character = $character->fresh();
                return $svc->statusForCharacter($character);
            })(),
            'ground_loot'        => GroundLoot::nearPoint($positionX, $positionY, 0.5)
                ->map(fn ($loot) => [
                    'id'         => $loot->id,
                    'x'          => (float) $loot->x,
                    'y'          => (float) $loot->y,
                    'items'      => $loot->items,
                    'owner_name' => $loot->dropped_by_name,
                    'expires_at' => $loot->expires_at?->toDateTimeString(),
                ])->values(),
        ]);
    }

    private function visibleProfessionKey(string $key): bool
    {
        static $keys = null;

        if ($keys === null) {
            $keys = Profession::query()
                ->where('bonuses->visible', true)
                ->whereIn('key', ProfessionSelectionService::SELECTABLE_KEYS)
                ->pluck('key')
                ->flip();
        }

        return $keys->has($key);
    }

    private function professionTree(?array $onlyKeys = null): array
    {
        $professions = Profession::with(['unlocks', 'specializations'])
            ->where('bonuses->visible', true)
            ->whereIn('key', ProfessionSelectionService::SELECTABLE_KEYS)
            ->when($onlyKeys !== null, fn ($query) => $query->whereIn('key', $onlyKeys))
            ->get()
            ->sortBy(fn (Profession $profession) => sprintf(
                '%02d-%03d',
                $profession->bonuses['category_order'] ?? 99,
                $profession->bonuses['order'] ?? 99
            ));

        return $professions
            ->groupBy('tree')
            ->map(fn ($items, $category) => [
                'key' => $category,
                'name' => $category,
                'sigil' => $this->categorySigil($category),
                'order' => $items->first()->bonuses['category_order'] ?? 99,
                'professions' => $items->map(fn (Profession $profession) => [
                    'key' => $profession->key,
                    'name' => $profession->name,
                    'category' => $profession->tree,
                    'sigil' => $profession->bonuses['sigil'] ?? strtoupper(substr($profession->name, 0, 2)),
                    'branches' => $profession->bonuses['branches'] ?? [],
                    'bonus_labels' => $profession->bonuses['bonus_labels'] ?? [],
                    'economic_role' => $profession->bonuses['economic_role'] ?? '',
                    'unlocks' => $profession->unlocks->map(fn ($unlock) => [
                        'level' => $unlock->level,
                        'label' => $unlock->label,
                        'type' => $unlock->type,
                        'description' => $unlock->description,
                    ])->values(),
                    'specializations' => $profession->specializations->map(fn ($specialization) => [
                        'name' => $specialization->name,
                        'description' => $specialization->description,
                        'required_level' => $specialization->required_level,
                    ])->values(),
                ])->values(),
            ])
            ->sortBy('order')
            ->values()
            ->all();
    }

    private function categorySigil(string $category): string
    {
        return match ($category) {
            'Recolte' => 'R',
            'Transformation' => 'T',
            'Construction' => 'C',
            'Agriculture' => 'A',
            'Combat' => 'CB',
            'Social' => 'S',
            default => strtoupper(substr($category, 0, 2)),
        };
    }

    public function map(Request $request): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $radius = min(30, max(6, (int) $request->integer('radius', 12)));
        $world = app(WorldGeneratorService::class);
        $mapResources = app(MapColorResourceService::class);
        $world->ensureChunk($character->x, $character->y, $radius);

        $tiles = MapTile::with(['nodes.resource'])
            ->whereBetween('x', [$character->x - $radius, $character->x + $radius])
            ->whereBetween('y', [$character->y - $radius, $character->y + $radius])
            ->get()
            ->map(function (MapTile $tile) use ($world, $mapResources) {
                $world->ensureNodesFor($tile);
                $biome = $mapResources->biomeFor($tile->x + 0.5, $tile->y + 0.5, $tile);

                return [
                    'x'            => $tile->x,
                    'y'            => $tile->y,
                    'terrain'      => $tile->terrain,
                    'biome'        => $biome['key'],
                    'biome_label'  => $biome['label'],
                    'walkable'     => $world->isWalkable($tile->x + 0.5, $tile->y + 0.5),
                    'quality'      => $tile->resource_quality,
                    'difficulty'   => $tile->difficulty,
                    'road'         => $tile->has_road,
                    'resources'    => $mapResources->resourcesForTile($tile),
                    'mining_nodes' => [], // Les zones de minage sont globales, voir nearby_mining_zones dans state()
                ];
            });

        $claims = Claim::with(['owner', 'buildings'])
            ->where(function ($query) use ($character, $radius, $request) {
                $query->where('owner_id', $request->user()->id)
                    ->orWhere(function ($query) use ($character, $radius) {
                        $query->whereBetween('x', [$character->x - $radius - 30, $character->x + $radius + 30])
                            ->whereBetween('y', [$character->y - $radius - 30, $character->y + $radius + 30]);
                    });
            })
            ->get()
            ->map(fn (Claim $claim) => app(ClaimService::class)->payload($claim, $request->user()->id, app(CharacterService::class)->firstOrCreateFor($request->user())->id));

        $regions = $world->regionsNear($character->x, $character->y, $radius)
            ->map(fn ($region) => [
                'id' => $region->id,
                'name' => $region->name,
                'polygon' => $region->polygon,
                'biome' => $region->biome,
                'owner_city_id' => $region->owner_city_id,
                'quality_modifier' => $region->quality_modifier,
            ]);

        return response()->json(['tiles' => $tiles, 'regions' => $regions, 'buildings' => [], 'claims' => $claims]);
    }

    public function placeClaim(Request $request): JsonResponse
    {
        $data = $request->validate(['x' => ['required', 'numeric'], 'y' => ['required', 'numeric']]);

        try {
            $claim = app(ClaimService::class)->place(
                app(CharacterService::class)->firstOrCreateFor($request->user()),
                (float) $data['x'],
                (float) $data['y']
            );

            return response()->json(['claim' => app(ClaimService::class)->payload($claim, $request->user()->id, app(CharacterService::class)->firstOrCreateFor($request->user())->id)]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function claim(Request $request, Claim $claim): JsonResponse
    {
        return response()->json(['claim' => app(ClaimService::class)->payload($claim, $request->user()->id, app(CharacterService::class)->firstOrCreateFor($request->user())->id)]);
    }

    public function buildClaim(Request $request, Claim $claim): JsonResponse
    {
        $data = $request->validate(['recipe' => ['required', 'string']]);

        try {
            $claim = app(ClaimService::class)->build(
                app(CharacterService::class)->firstOrCreateFor($request->user()),
                $claim,
                $data['recipe']
            );

            return response()->json(['claim' => app(ClaimService::class)->payload($claim, $request->user()->id, app(CharacterService::class)->firstOrCreateFor($request->user())->id)]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function claimChest(Request $request, Claim $claim): JsonResponse
    {
        $svc = app(ClaimService::class);
        return response()->json([
            'has_chest' => $claim->hasChest(),
            'chest'     => $claim->hasChest() ? $svc->chestSummary($claim) : [],
        ]);
    }

    public function claimChestDeposit(Request $request, Claim $claim): JsonResponse
    {
        $data      = $request->validate([
            'item_key' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        try {
            app(ClaimService::class)->depositToChest($character, $claim, $data['item_key'], $data['quantity']);
            return response()->json([
                'message' => "{$data['quantity']}× déposé dans le coffre.",
                'chest'   => app(ClaimService::class)->chestSummary($claim),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function claimCreateParcel(Request $request, Claim $claim): JsonResponse
    {
        $data      = $request->validate(['type' => 'required|string']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        try {
            $parcel = app(ClaimService::class)->createParcel($character, $claim, $data['type']);
            return response()->json(['claim' => app(ClaimService::class)->payload($claim->fresh(), $request->user()->id, $character->id)]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function claimAssignParcel(Request $request, Claim $claim, ClaimParcel $parcel): JsonResponse
    {
        $data      = $request->validate(['character_name' => 'required|string']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        try {
            app(ClaimService::class)->assignParcel($character, $parcel, $data['character_name']);
            return response()->json(['claim' => app(ClaimService::class)->payload($claim->fresh(), $request->user()->id, $character->id)]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function claimRevokeParcel(Request $request, Claim $claim, ClaimParcel $parcel): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        try {
            app(ClaimService::class)->revokeParcel($character, $parcel);
            return response()->json(['claim' => app(ClaimService::class)->payload($claim->fresh(), $request->user()->id, $character->id)]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    // ── Armées ────────────────────────────────────────────────────────────

    public function createArmy(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => 'required|string|max:60']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            $army = app(ArmyService::class)->createArmy($character, $data['name']);
            return response()->json(['army' => app(ArmyService::class)->armyPayload($army, $character)]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function inviteToArmy(Request $request, Army $army): JsonResponse
    {
        $data = $request->validate(['character_name' => 'required|string']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $target = GameCharacter::where('name', $data['character_name'])->whereNull('died_at')->first();
        if (! $target) return response()->json(['error' => 'Personnage introuvable.'], 422);
        try {
            app(ArmyService::class)->inviteToArmy($character, $target, $army);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function leaveArmy(Request $request, Army $army): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            app(ArmyService::class)->leaveArmy($character);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function promoteToOfficer(Request $request, Army $army): JsonResponse
    {
        $data = $request->validate(['character_name' => 'required|string']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $target = GameCharacter::where('name', $data['character_name'])->whereNull('died_at')->first();
        if (! $target) return response()->json(['error' => 'Personnage introuvable.'], 422);
        try {
            app(ArmyService::class)->promoteToOfficer($character, $target, $army);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function transferCommand(Request $request, Army $army): JsonResponse
    {
        $data = $request->validate(['character_name' => 'required|string']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $target = GameCharacter::where('name', $data['character_name'])->whereNull('died_at')->first();
        if (! $target) return response()->json(['error' => 'Personnage introuvable.'], 422);
        try {
            app(ArmyService::class)->transferCommand($character, $target, $army);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    // ── Groupes militaires ────────────────────────────────────────────────

    public function createMilitaryGroup(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => 'required|string|max:60', 'army_id' => 'nullable|integer']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            $group = app(ArmyService::class)->createGroup($character, $data['name'], $data['army_id'] ?? null);
            return response()->json(['group' => app(ArmyService::class)->groupPayload($group, $character)]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function inviteToGroup(Request $request, MilitaryGroup $group): JsonResponse
    {
        $data = $request->validate(['character_name' => 'required|string']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $target = GameCharacter::where('name', $data['character_name'])->whereNull('died_at')->first();
        if (! $target) return response()->json(['error' => 'Personnage introuvable.'], 422);
        try {
            app(ArmyService::class)->inviteToGroup($character, $target, $group);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function leaveMilitaryGroup(Request $request, MilitaryGroup $group): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            app(ArmyService::class)->leaveGroup($character);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function toggleFollowLeader(Request $request, MilitaryGroup $group): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            $following = app(ArmyService::class)->toggleFollow($character, $group);
            return response()->json(['ok' => true, 'following' => $following]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function orderGroupMove(Request $request, MilitaryGroup $group): JsonResponse
    {
        $data = $request->validate(['x' => 'required|numeric', 'y' => 'required|numeric']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        if ((int) $group->leader_character_id !== (int) $character->id) {
            return response()->json(['error' => 'Seul le chef du groupe peut ordonner un déplacement.'], 422);
        }

        $group->loadMissing('members.character');
        $moved = [];
        $errors = [];

        foreach ($group->members as $member) {
            $memberChar = $member->character;
            if (! $memberChar || ! $member->follow_leader) continue;
            try {
                app(MovementService::class)->start($memberChar, (float) $data['x'], (float) $data['y']);
                $moved[] = $memberChar->name;
            } catch (Throwable $e) {
                $errors[] = "{$memberChar->name}: {$e->getMessage()}";
            }
        }

        return response()->json(['moved' => $moved, 'errors' => $errors]);
    }

    // ── Invitations militaires ─────────────────────────────────────────────

    public function militaryInvitations(Request $request): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $invitations = app(ArmyService::class)->pendingInvitations($character);
        return response()->json(['invitations' => $invitations->map(fn ($inv) => [
            'id'           => $inv->id,
            'type'         => $inv->type,
            'target_id'    => $inv->target_id,
            'invited_by'   => $inv->invitedBy?->name,
            'created_at'   => $inv->created_at?->toISOString(),
        ])->values()]);
    }

    public function acceptMilitaryInvitation(Request $request, MilitaryInvitation $invitation): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            app(ArmyService::class)->acceptInvitation($character, $invitation);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function declineMilitaryInvitation(Request $request, MilitaryInvitation $invitation): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            app(ArmyService::class)->declineInvitation($character, $invitation);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    // ── Combat ─────────────────────────────────────────────────────────────

    public function observeGroup(Request $request, MilitaryGroup $group): JsonResponse
    {
        return response()->json(['observation' => app(CombatService::class)->observe($group)]);
    }

    public function engageGroup(Request $request, MilitaryGroup $group): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $myGroup = app(ArmyService::class)->groupMemberOf($character)?->group;
        if (! $myGroup) return response()->json(['error' => 'Vous n\'êtes pas dans un groupe militaire.'], 422);
        try {
            $result = app(CombatService::class)->engage($character, $myGroup, $group, 'engage');
            return response()->json(['result' => $result]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function ambushGroup(Request $request, MilitaryGroup $group): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $myGroup = app(ArmyService::class)->groupMemberOf($character)?->group;
        if (! $myGroup) return response()->json(['error' => 'Vous n\'êtes pas dans un groupe militaire.'], 422);
        try {
            $result = app(CombatService::class)->ambush($character, $myGroup, $group);
            return response()->json(['result' => $result]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function interceptGroup(Request $request, MilitaryGroup $group): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $myGroup = app(ArmyService::class)->groupMemberOf($character)?->group;
        if (! $myGroup) return response()->json(['error' => 'Vous n\'êtes pas dans un groupe militaire.'], 422);
        try {
            $result = app(CombatService::class)->intercept($character, $myGroup, $group);
            return response()->json(['result' => $result]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    // ── Prisonniers ────────────────────────────────────────────────────────

    public function prisonerStatus(Request $request): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        return response()->json(app(PrisonerService::class)->prisonerStatusPayload($character));
    }

    public function releasePrisoner(Request $request, Prisoner $prisoner): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            app(PrisonerService::class)->release($character, $prisoner);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function lootPrisoner(Request $request, Prisoner $prisoner): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            $looted = app(PrisonerService::class)->lootEquipment($character, $prisoner);
            return response()->json(['ok' => true, 'looted' => $looted]);
        } catch (Throwable $e) { return response()->json(['error' => $e->getMessage()], 422); }
    }

    public function building(Request $request, Building $building): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        $distance = abs($character->x - $building->x) + abs($character->y - $building->y);

        if ($distance > 2) {
            return response()->json(['message' => 'Batiment trop eloigne.'], 422);
        }

        return response()->json([
            'building' => $this->buildingPayload($building, $request->user()->id),
            'storage' => app(BuildingStorageService::class)->summary($building),
            'inventory' => $character->fresh('inventory.item')->inventory->map(fn ($stack) => [
                'id' => $stack->id,
                'item' => $stack->item->name,
                'key' => $stack->item->key,
                'quantity' => $stack->quantity,
                'durability' => $stack->durability,
            ])->values(),
        ]);
    }

    public function transferBuilding(Request $request, Building $building): JsonResponse
    {
        $data = $request->validate([
            'direction' => ['required', 'in:to_building,to_character'],
            'stack_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $character = app(CharacterService::class)->firstOrCreateFor($request->user());
            $storage = app(BuildingStorageService::class);
            $summary = $data['direction'] === 'to_building'
                ? $storage->transferToBuilding($character, $building, $data['stack_id'], $data['quantity'])
                : $storage->transferToCharacter($character, $building, $data['stack_id'], $data['quantity']);

            return response()->json([
                'storage' => $summary,
                'inventory' => $character->fresh('inventory.item')->inventory->map(fn ($stack) => [
                    'id' => $stack->id,
                    'item' => $stack->item->name,
                    'key' => $stack->item->key,
                    'quantity' => $stack->quantity,
                    'durability' => $stack->durability,
                ])->values(),
            ]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function move(Request $request): JsonResponse
    {
        $data = $request->validate([
            'x' => ['required', 'numeric'],
            'y' => ['required', 'numeric'],
            'mode' => ['nullable', 'in:walk,run'],
        ]);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            $movement = app(MovementService::class)->start($character, (float) $data['x'], (float) $data['y'], $data['mode'] ?? 'walk');
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        // Auto-move followers if current character is a group leader
        try {
            $gm = \App\Models\MilitaryGroupMember::with('group.members.character')
                ->where('character_id', $character->id)
                ->first();
            if ($gm && (int) $gm->group->leader_character_id === (int) $character->id) {
                foreach ($gm->group->members as $member) {
                    if (! $member->follow_leader || (int) $member->character_id === (int) $character->id) continue;
                    try {
                        app(MovementService::class)->start($member->character, (float) $data['x'], (float) $data['y'], $data['mode'] ?? 'walk');
                    } catch (\Throwable) {}
                }
            }
        } catch (\Throwable) {}

        return response()->json(['movement' => $movement]);
    }

    public function toggleRun(Request $request): JsonResponse
    {
        try {
            $movement = app(MovementService::class)->toggleRun(
                app(CharacterService::class)->firstOrCreateFor($request->user())
            );

            return response()->json(['movement' => $movement]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function stopMovement(Request $request): JsonResponse
    {
        try {
            app(MovementService::class)->stop(
                app(CharacterService::class)->firstOrCreateFor($request->user())
            );

            return response()->json(['ok' => true]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function selectProfessions(Request $request): JsonResponse
    {
        $data = $request->validate([
            'professions' => ['required', 'array', 'size:1'],
            'professions.*' => ['required', 'string'],
        ]);

        try {
            $character = app(CharacterService::class)->firstOrCreateFor($request->user());
            app(ProfessionSelectionService::class)->select($character, $data['professions']);

            return response()->json(['selected' => app(ProfessionSelectionService::class)->selectedKeys($character)]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function mine(Request $request): JsonResponse
    {
        $data = $request->validate(['zone_id' => ['required', 'integer']]);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            $action = app(MiningService::class)->mine($character, (int) $data['zone_id']);
            return response()->json(['mining_action' => $action]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function mineSearch(Request $request): JsonResponse
    {
        $data = $request->validate(['resource_type' => ['required', 'string']]);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        try {
            $action = app(MiningService::class)->search($character, $data['resource_type']);
            return response()->json(['mining_action' => $action]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function gather(Request $request): JsonResponse
    {
        $data = $request->validate([
            'resource' => ['required', 'string'],
        ]);

        try {
            $result = app(GatheringService::class)->start(
                app(CharacterService::class)->firstOrCreateFor($request->user()),
                $data['resource']
            );

            return response()->json(['gathering_action' => $result]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function craft(Request $request): JsonResponse
    {
        $data = $request->validate(['recipe' => ['required', 'string']]);

        try {
            return response()->json(['result' => app(CraftingService::class)->craft(
                app(CharacterService::class)->firstOrCreateFor($request->user()),
                $data['recipe']
            )]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function build(Request $request): JsonResponse
    {
        $data = $request->validate([
            'recipe' => ['required', 'string'],
            'x' => ['required', 'numeric'],
            'y' => ['required', 'numeric'],
        ]);

        try {
            return response()->json(['building' => app(BuildingService::class)->build(
                app(CharacterService::class)->firstOrCreateFor($request->user()),
                $data['recipe'],
                (float) $data['x'],
                (float) $data['y']
            )]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function dropInventory(Request $request): JsonResponse
    {
        $data      = $request->validate([
            'stack_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        $stack = \App\Models\Inventory::where('id', $data['stack_id'])
            ->where('character_id', $character->id)
            ->first();

        if (! $stack) {
            return response()->json(['error' => 'Stack introuvable.'], 404);
        }

        $take = min($data['quantity'], $stack->quantity);
        $stack->quantity -= $take;
        $stack->quantity > 0 ? $stack->save() : $stack->delete();

        app(\App\Services\InventoryService::class)->refreshWeight($character);

        return response()->json(['message' => "{$take}× jeté(s).", 'dropped' => $take]);
    }

    public function pickupLoot(Request $request): JsonResponse
    {
        $data      = $request->validate(['ground_loot_id' => 'required|integer']);
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());

        try {
            $picked = app(DeathService::class)->pickupLoot($character, $data['ground_loot_id']);
            return response()->json(['message' => 'Loot ramassé.', 'items' => $picked]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function attack(Request $request): JsonResponse
    {
        $character = app(CharacterService::class)->firstOrCreateFor($request->user());
        if (!$character || $character->died_at !== null) {
            return response()->json(['error' => 'Impossible.'], 422);
        }

        $targetId = $request->integer('target_id');
        $target   = GameCharacter::whereNull('died_at')->find($targetId);

        if (!$target || $target->id === $character->id) {
            return response()->json(['error' => 'Cible invalide.'], 422);
        }

        $cx = (float) ($character->precise_x ?? $character->x);
        $cy = (float) ($character->precise_y ?? $character->y);
        $tx = (float) ($target->precise_x ?? $target->x);
        $ty = (float) ($target->precise_y ?? $target->y);

        if (hypot($cx - $tx, $cy - $ty) > 0.5) {
            return response()->json(['error' => 'Cible trop loin (rayon 500m).'], 422);
        }

        $bitten = app(LykhanService::class)->tryBite($character, $target);

        return response()->json([
            'message' => $bitten
                ? "Vous mordez {$target->name}. Une sensation étrange se répand en lui..."
                : "Vous attaquez {$target->name}.",
            'bitten'  => $bitten,
        ]);
    }

    private function nearbyCharacters(GameCharacter $character, float $px, float $py): array
    {
        $knownIds = Trade::where(fn ($q) => $q->where('initiator_id', $character->id)->orWhere('receiver_id', $character->id))
            ->get(['initiator_id', 'receiver_id'])
            ->flatMap(fn ($t) => [$t->initiator_id, $t->receiver_id])
            ->filter(fn ($id) => $id !== $character->id)
            ->unique()
            ->flip();

        // Charge les infos de guilde du joueur courant
        $myMember = GuildMember::where('character_id', $character->id)->first();
        $myGuildId = $myMember?->guild_id;
        $myGroupId = $myMember?->group_id;

        $nearbies = GameCharacter::query()
            ->where('id', '!=', $character->id)
            ->whereNull('died_at')
            ->whereBetween('x', [(int) floor($px) - 6, (int) floor($px) + 6])
            ->whereBetween('y', [(int) floor($py) - 6, (int) floor($py) + 6])
            ->limit(50)
            ->get(['id', 'name', 'x', 'y', 'precise_x', 'precise_y'])
            ->filter(function (GameCharacter $c) use ($px, $py) {
                $cx = (float) ($c->precise_x ?? $c->x);
                $cy = (float) ($c->precise_y ?? $c->y);

                return hypot($cx - $px, $cy - $py) <= 5.0;
            });

        if ($nearbies->isNotEmpty()) {
            $nearbyIds = $nearbies->pluck('id');
            $memberMap = GuildMember::whereIn('character_id', $nearbyIds)
                ->get(['character_id', 'guild_id', 'group_id', 'rank'])
                ->keyBy('character_id');
        } else {
            $memberMap = collect();
        }

        return $nearbies->map(function (GameCharacter $c) use ($knownIds, $memberMap, $myGuildId, $myGroupId) {
            $member = $memberMap->get($c->id);

            return [
                'id'         => $c->id,
                'name'       => $c->name,
                'px'         => (float) ($c->precise_x ?? $c->x),
                'py'         => (float) ($c->precise_y ?? $c->y),
                'identified' => $knownIds->has($c->id),
                'guild_id'   => $member?->guild_id,
                'group_id'   => $member?->group_id,
                'same_guild' => $myGuildId && $member?->guild_id === $myGuildId,
                'same_group' => $myGroupId && $member?->group_id === $myGroupId,
            ];
        })->values()->all();
    }

    private function militaryPayload(GameCharacter $character): array
    {
        $armySvc         = app(ArmyService::class);
        $armyMembership  = $armySvc->armyMemberOf($character);
        $groupMembership = $armySvc->groupMemberOf($character);
        $group           = $groupMembership?->group;

        $activeCombat = null;
        $recentCombats = [];
        if ($group) {
            $log = \App\Models\CombatLog::where('status', 'active')
                ->where(fn ($q) => $q
                    ->where('attacker_group_id', $group->id)
                    ->orWhere('defender_group_id', $group->id)
                )
                ->with(['attackerGroup', 'defenderGroup'])
                ->latest()
                ->first();

            if ($log) {
                $activeCombat = [
                    'id'            => $log->id,
                    'attacker'      => $log->attackerGroup?->name,
                    'defender'      => $log->defenderGroup?->name,
                    'round'         => $log->round_count,
                    'next_round_at' => $log->next_round_at?->toISOString(),
                    'action_type'   => $log->action_type,
                ];
            }

            $recentCombats = \App\Models\CombatLog::where('status', 'finished')
                ->where(fn ($q) => $q
                    ->where('attacker_group_id', $group->id)
                    ->orWhere('defender_group_id', $group->id)
                )
                ->with(['attackerGroup', 'defenderGroup'])
                ->orderByDesc('updated_at')
                ->limit(5)
                ->get()
                ->map(fn ($cl) => [
                    'id'          => $cl->id,
                    'winner'      => $cl->winner,
                    'type'        => $cl->action_type,
                    'attacker'    => $cl->attackerGroup?->name,
                    'defender'    => $cl->defenderGroup?->name,
                    'rounds'      => $cl->details['rounds'] ?? [],
                    'finished_at' => $cl->updated_at?->toISOString(),
                ])->values()->all();
        }

        return [
            'army'           => $armyMembership
                ? $armySvc->armyPayload($armyMembership->army->load(['members.character', 'groups.members.character', 'groups.leader']), $character)
                : null,
            'group'          => $group
                ? $armySvc->groupPayload($group->load(['members.character', 'leader']), $character)
                : null,
            'active_combat'  => $activeCombat,
            'recent_combats' => $recentCombats,
            'nearby_groups'  => $this->nearbyMilitaryGroups($character, $group),
        ];
    }

    private function nearbyMilitaryGroups(GameCharacter $character, ?MilitaryGroup $myGroup): array
    {
        $px = (float) ($character->precise_x ?? $character->x);
        $py = (float) ($character->precise_y ?? $character->y);

        $nearbyCharIds = GameCharacter::query()
            ->where('id', '!=', $character->id)
            ->whereNull('died_at')
            ->whereBetween('x', [(int) floor($px) - 15, (int) floor($px) + 15])
            ->whereBetween('y', [(int) floor($py) - 15, (int) floor($py) + 15])
            ->pluck('id');

        if ($nearbyCharIds->isEmpty()) return [];

        $groupIds = \App\Models\MilitaryGroupMember::whereIn('character_id', $nearbyCharIds)
            ->pluck('group_id')
            ->unique();

        if ($myGroup) {
            $groupIds = $groupIds->reject(fn ($id) => $id === $myGroup->id);
        }

        if ($groupIds->isEmpty()) return [];

        return \App\Models\MilitaryGroup::whereIn('id', $groupIds)
            ->with(['members', 'leader', 'army'])
            ->get()
            ->map(fn ($g) => [
                'id'           => $g->id,
                'name'         => $g->name,
                'army_name'    => $g->army?->name,
                'leader_name'  => $g->leader?->name,
                'member_count' => $g->members->count(),
                'px'           => (float) ($g->leader?->precise_x ?? $g->leader?->x ?? 0),
                'py'           => (float) ($g->leader?->precise_y ?? $g->leader?->y ?? 0),
            ])->values()->all();
    }

    private function guildPayload(GameCharacter $character): ?array
    {
        $member = GuildMember::with(['guild.city', 'group'])
            ->where('character_id', $character->id)
            ->first();

        if (! $member) {
            // Vérifie si demande en attente
            $pending = \App\Models\GuildJoinRequest::where('character_id', $character->id)
                ->where('status', 'pending')
                ->with('guild.city')
                ->first();

            return $pending ? [
                'member'          => null,
                'pending_request' => ['guild_id' => $pending->guild_id, 'guild_name' => $pending->guild?->name],
            ] : null;
        }

        $guild = $member->guild;

        return [
            'member' => [
                'guild_id'   => $guild->id,
                'guild_name' => $guild->name,
                'city_name'  => $guild->city?->name,
                'rank'       => $member->rank,
                'group_id'   => $member->group_id,
                'group_name' => $member->group?->name,
                'is_master'  => $guild->guild_master_character_id === $character->id,
            ],
            'pending_request' => null,
        ];
    }

    private function buildingPayload(Building $building, int $userId): array
    {
        $ownerId = (int) ($building->owner_id ?? $building->owner_user_id);

        return [
            'id' => $building->id,
            'owner_id' => $ownerId,
            'owned' => $ownerId === $userId,
            'building_type' => $building->building_type ?? $building->key,
            'key' => $building->key,
            'name' => $building->name,
            'category' => $building->category,
            'x' => $building->x,
            'y' => $building->y,
            'world_x' => (float) ($building->world_x ?? ($building->x + 0.5)),
            'world_y' => (float) ($building->world_y ?? ($building->y + 0.5)),
            'rotation' => (float) ($building->rotation ?? 0),
            'size' => (float) ($building->size ?? 0.8),
            'width_tiles' => (int) ($building->width_tiles ?? 1),
            'height_tiles' => (int) ($building->height_tiles ?? 1),
            'level' => $building->level,
            'durability' => $building->durability,
            'storage_capacity' => $building->storage_capacity,
            'storage_slots' => $building->storage_slots ?? 0,
            'used_slots' => $building->inventory()->count(),
            'sprite' => $building->bonuses['sprite'] ?? ($building->building_type ?? $building->key),
            'city_id' => $building->city_id,
            'mayor_user_id' => $building->city_id ? $building->city?->mayor_user_id : null,
            'guild_id' => $building->city_id ? $building->city?->guild?->id : null,
        ];
    }
}
