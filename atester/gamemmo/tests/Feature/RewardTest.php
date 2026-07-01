<?php

namespace Tests\Feature;

use App\Models\Reward;
use App\Models\RewardClaim;
use App\Models\User;
use Tests\TestCase;

class RewardTest extends TestCase
{
    public function test_parent_can_access_manage_page(): void
    {
        $this->actingAsWithHousehold();

        $this->get('/rewards/manage')->assertOk();
    }

    public function test_child_cannot_access_manage_page(): void
    {
        [$parent, $household] = $this->createUserWithHousehold();
        $child = User::factory()->create();
        $household->members()->attach($child->id, ['role' => 'child', 'color' => '#ef4444']);
        $this->actingAs($child);

        $this->get('/rewards/manage')->assertStatus(403);
    }

    public function test_parent_can_create_reward(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/rewards', [
            'title'           => 'Cinéma',
            'icon'            => '🎬',
            'points_required' => 50,
        ])->assertRedirect();

        $this->assertDatabaseHas('rewards', [
            'household_id'    => $household->id,
            'title'           => 'Cinéma',
            'points_required' => 50,
        ]);
    }

    public function test_child_cannot_create_reward(): void
    {
        [$parent, $household] = $this->createUserWithHousehold();
        $child = User::factory()->create();
        $household->members()->attach($child->id, ['role' => 'child', 'color' => '#ef4444']);
        $this->actingAs($child);

        $this->post('/rewards', [
            'title'           => 'Hack',
            'icon'            => '🎁',
            'points_required' => 10,
        ])->assertStatus(403);
    }

    public function test_parent_can_delete_reward(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $reward = Reward::factory()->create([
            'household_id' => $household->id,
            'created_by'   => $user->id,
        ]);

        $this->delete("/rewards/{$reward->id}")->assertRedirect();

        $this->assertDatabaseMissing('rewards', ['id' => $reward->id]);
    }

    public function test_user_can_claim_reward_with_enough_points(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $household->members()->updateExistingPivot($user->id, ['points_total' => 100]);

        $reward = Reward::factory()->create([
            'household_id'    => $household->id,
            'created_by'      => $user->id,
            'points_required' => 50,
            'is_active'       => true,
        ]);

        $this->post("/rewards/{$reward->id}/claim")->assertRedirect();

        $this->assertDatabaseHas('reward_claims', [
            'reward_id' => $reward->id,
            'user_id'   => $user->id,
            'status'    => 'pending',
        ]);
    }

    public function test_user_cannot_claim_reward_without_enough_points(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $reward = Reward::factory()->create([
            'household_id'    => $household->id,
            'created_by'      => $user->id,
            'points_required' => 100,
            'is_active'       => true,
        ]);

        $this->post("/rewards/{$reward->id}/claim")->assertSessionHasErrors('error');
    }

    public function test_parent_can_approve_claim(): void
    {
        [$parent, $household] = $this->actingAsWithHousehold();

        $child = User::factory()->create();
        $household->members()->attach($child->id, ['role' => 'child', 'color' => '#ef4444', 'points_total' => 50]);

        $reward = Reward::factory()->create([
            'household_id'    => $household->id,
            'created_by'      => $parent->id,
            'points_required' => 20,
        ]);

        $claim = RewardClaim::create([
            'reward_id' => $reward->id,
            'user_id'   => $child->id,
            'status'    => 'pending',
        ]);

        $this->post("/rewards/claims/{$claim->id}/approve", [
            'action' => 'approve',
        ])->assertRedirect();

        $this->assertDatabaseHas('reward_claims', [
            'id'     => $claim->id,
            'status' => 'approved',
        ]);
    }

    public function test_parent_can_reject_claim(): void
    {
        [$parent, $household] = $this->actingAsWithHousehold();

        $child = User::factory()->create();
        $household->members()->attach($child->id, ['role' => 'child', 'color' => '#ef4444', 'points_total' => 50]);

        $reward = Reward::factory()->create([
            'household_id'    => $household->id,
            'created_by'      => $parent->id,
            'points_required' => 20,
        ]);

        $claim = RewardClaim::create([
            'reward_id' => $reward->id,
            'user_id'   => $child->id,
            'status'    => 'pending',
        ]);

        $this->post("/rewards/claims/{$claim->id}/approve", [
            'action' => 'reject',
        ])->assertRedirect();

        $this->assertDatabaseHas('reward_claims', [
            'id'     => $claim->id,
            'status' => 'rejected',
        ]);
    }

    public function test_user_cannot_claim_reward_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $reward = Reward::factory()->create([
            'household_id'    => $otherHousehold->id,
            'created_by'      => $otherUser->id,
            'points_required' => 10,
        ]);

        $this->post("/rewards/{$reward->id}/claim")->assertStatus(403);
    }
}
