<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Building;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\MapTile;
use App\Models\MiningAction;
use App\Models\Profession;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_authenticated_player_receives_game_state(): void
    {
        $this->seed();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/game/state')
            ->assertOk()
            ->assertJsonStructure([
                'character' => ['id', 'name', 'x', 'y', 'health', 'endurance'],
                'inventory',
                'skills',
                'profession_tree',
                'recipes',
            ]);

        $this->actingAs($user)
            ->getJson('/api/game/state')
            ->assertJsonFragment(['name' => 'Transformation'])
            ->assertJsonFragment(['name' => 'Macon'])
            ->assertJsonFragment(['name' => 'Cuisinier'])
            ->assertJsonFragment(['name' => 'Ingenieur siege'])
            ->assertJsonFragment(['name' => 'Diplomate']);
    }

    public function test_locked_profession_tree_only_returns_selected_professions(): void
    {
        $this->seed();

        $user = User::factory()->create();
        $this->actingAs($user)->getJson('/api/game/state')->assertOk();

        $this->actingAs($user)
            ->postJson('/api/game/professions/select', [
                'professions' => ['lumberjack', 'farmer', 'carpenter'],
            ])
            ->assertOk();

        $response = $this->actingAs($user)
            ->getJson('/api/game/state')
            ->assertOk()
            ->assertJsonPath('profession_selection.locked', true);

        $keys = collect($response->json('profession_tree'))
            ->flatMap(fn (array $category) => collect($category['professions'])->pluck('key'))
            ->values()
            ->all();

        $this->assertSame(['lumberjack', 'carpenter', 'farmer'], $keys);
        $this->assertNotContains('miner', $keys);
    }

    public function test_gathering_wood_grants_lumberjack_xp_and_uses_level_bonus(): void
    {
        $this->seed();

        $user = User::factory()->create();
        $this->actingAs($user)->getJson('/api/game/state')->assertOk();
        $character = $user->character()->firstOrFail();

        $this->actingAs($user)
            ->postJson('/api/game/professions/select', [
                'professions' => ['lumberjack', 'farmer', 'carpenter'],
            ])
            ->assertOk();

        $profession = Profession::where('key', 'lumberjack')->firstOrFail();
        Skill::where('character_id', $character->id)
            ->where('profession_id', $profession->id)
            ->firstOrFail()
            ->forceFill(['level' => 30, 'xp' => 2900])
            ->save();

        $character->forceFill([
            'x' => -20,
            'y' => -20,
            'precise_x' => -20.0,
            'precise_y' => -20.0,
        ])->save();

        MapTile::updateOrCreate(
            ['x' => -20, 'y' => -20],
            [
                'terrain' => 'forest',
                'resource_quality' => 50,
                'difficulty' => 3,
                'resources' => ['wood', 'branches'],
                'has_road' => false,
            ]
        );

        $started = $this->actingAs($user)
            ->postJson('/api/game/gather', ['resource' => 'wood'])
            ->assertOk()
            ->json('gathering_action');

        $duration = strtotime($started['ends_at']) - strtotime($started['started_at']);
        $this->assertLessThan(60, $duration);

        $character = $character->fresh();
        $meta = $character->meta;
        $meta['gathering_action']['ends_at'] = now()->subSecond()->toISOString();
        $character->forceFill(['meta' => $meta])->save();

        $this->actingAs($user)
            ->getJson('/api/game/state')
            ->assertOk()
            ->assertJsonPath('gathering_result.resource_type', 'wood')
            ->assertJsonPath('gathering_result.profession', 'Bucheron');

        $this->assertGreaterThan(2900, Skill::where('character_id', $character->id)
            ->where('profession_id', $profession->id)
            ->value('xp'));
    }

    public function test_mining_action_always_completes_with_resources(): void
    {
        $this->seed();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/game/state')
            ->assertOk();

        $this->actingAs($user)
            ->postJson('/api/game/mine', ['x' => 51, 'y' => 50])
            ->assertOk()
            ->assertJsonStructure(['mining_action' => ['id', 'started_at', 'ends_at']]);

        MiningAction::query()->update(['ends_at' => now()->subSecond()]);

        $this->actingAs($user)
            ->getJson('/api/game/state')
            ->assertOk()
            ->assertJsonStructure(['mining_result' => ['item', 'quantity', 'quality', 'reserve_remaining']]);
    }

    public function test_player_cannot_move_to_blocked_water_tile(): void
    {
        $this->seed();

        $user = User::factory()->create();
        $this->actingAs($user)->getJson('/api/game/state')->assertOk();

        MapTile::updateOrCreate(
            ['x' => 51, 'y' => 50],
            [
                'terrain' => 'lake',
                'resource_quality' => 40,
                'difficulty' => 5,
                'resources' => ['water'],
                'has_road' => false,
            ]
        );

        $this->actingAs($user)
            ->postJson('/api/game/move', ['x' => 51, 'y' => 50])
            ->assertUnprocessable()
            ->assertJsonFragment(['message' => 'Zone inaccessible.']);
    }

    public function test_pathfinding_routes_around_blocked_water(): void
    {
        $this->seed();

        $user = User::factory()->create();
        $this->actingAs($user)->getJson('/api/game/state')->assertOk();

        foreach ([[51, 50, 'lake'], [51, 49, 'plain'], [50, 49, 'plain'], [52, 49, 'plain'], [52, 50, 'plain']] as [$x, $y, $terrain]) {
            MapTile::updateOrCreate(
                ['x' => $x, 'y' => $y],
                [
                    'terrain' => $terrain,
                    'resource_quality' => 40,
                    'difficulty' => $terrain === 'lake' ? 5 : 1,
                    'resources' => $terrain === 'lake' ? ['water'] : ['plant_fibers'],
                    'has_road' => false,
                ]
            );
        }

        $response = $this->actingAs($user)
            ->postJson('/api/game/move', ['x' => 52, 'y' => 50])
            ->assertOk();

        $path = collect($response->json('movement.path'));

        $this->assertFalse($path->contains(fn ($point) => floor($point['x']) === 51.0 && floor($point['y']) === 50.0));
        $this->assertGreaterThan(2, $path->count());
    }

    public function test_player_can_use_owned_chest_storage(): void
    {
        $this->seed();

        $user = User::factory()->create();
        $this->actingAs($user)->getJson('/api/game/state')->assertOk();
        $character = $user->character()->first();
        $item = Item::where('key', 'wood')->firstOrFail();
        $stack = Inventory::create([
            'character_id' => $character->id,
            'item_id' => $item->id,
            'quantity' => 3,
            'quality' => 40,
        ]);
        $chest = Building::create([
            'owner_id' => $user->id,
            'owner_user_id' => $user->id,
            'building_type' => 'chest',
            'key' => 'chest',
            'name' => 'Coffre',
            'category' => 'survie',
            'x' => 50,
            'y' => 51,
            'world_x' => 50,
            'world_y' => 51,
            'quality' => 30,
            'storage_capacity' => 80,
            'storage_slots' => 12,
            'durability' => 60,
            'bonuses' => ['sprite' => 'chest'],
        ]);

        $this->actingAs($user)
            ->postJson("/api/game/buildings/{$chest->id}/transfer", [
                'direction' => 'to_building',
                'stack_id' => $stack->id,
                'quantity' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('storage.items.0.quantity', 1);

        $buildingStackId = $chest->inventory()->first()->id;

        $this->actingAs($user)
            ->postJson("/api/game/buildings/{$chest->id}/transfer", [
                'direction' => 'to_character',
                'stack_id' => $buildingStackId,
                'quantity' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('storage.used_slots', 0);
    }

    public function test_map_returns_organic_regions_and_precise_nodes(): void
    {
        $this->seed();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/game/map?radius=8')
            ->assertOk()
            ->assertJsonStructure([
                'tiles' => [['x', 'y', 'terrain', 'walkable']],
                'regions' => [['id', 'name', 'polygon', 'biome', 'quality_modifier']],
                'buildings',
            ]);
    }
}
