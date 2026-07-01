<?php

namespace Tests;

use App\Models\Household;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function createUserWithHousehold(array $userAttrs = []): array
    {
        $user = User::factory()->create($userAttrs);

        $household = Household::factory()->create(['owner_id' => $user->id]);

        $household->members()->attach($user->id, [
            'role'  => 'parent',
            'color' => '#3b82f6',
        ]);

        return [$user, $household];
    }

    protected function actingAsWithHousehold(array $userAttrs = []): array
    {
        [$user, $household] = $this->createUserWithHousehold($userAttrs);
        $this->actingAs($user);
        return [$user, $household];
    }
}
