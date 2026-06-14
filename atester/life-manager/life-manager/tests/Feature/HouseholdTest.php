<?php

namespace Tests\Feature;

use App\Models\Household;
use App\Models\User;
use Tests\TestCase;

class HouseholdTest extends TestCase
{
    public function test_user_can_create_household(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/household', ['name' => 'Famille Dupont'])
            ->assertRedirect('/');

        $this->assertDatabaseHas('households', ['name' => 'Famille Dupont', 'owner_id' => $user->id]);
        $this->assertDatabaseHas('household_user', ['user_id' => $user->id, 'role' => 'parent']);
    }

    public function test_user_can_join_household_with_invite_code(): void
    {
        [$owner, $household] = $this->createUserWithHousehold();
        $joiner = User::factory()->create();
        $this->actingAs($joiner);

        $this->post('/household/join', ['invite_code' => $household->invite_code])
            ->assertRedirect('/');

        $this->assertDatabaseHas('household_user', [
            'household_id' => $household->id,
            'user_id'      => $joiner->id,
            'role'         => 'guest',
        ]);
    }

    public function test_user_cannot_join_household_twice(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/household/join', ['invite_code' => $household->invite_code])
            ->assertSessionHasErrors('invite_code');
    }

    public function test_invalid_invite_code_returns_404(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/household/join', ['invite_code' => 'INVALID00'])
            ->assertStatus(404);
    }

    public function test_user_without_household_is_redirected(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/')->assertRedirect();
    }
}
