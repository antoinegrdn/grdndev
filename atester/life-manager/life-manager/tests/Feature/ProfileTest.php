<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    public function test_profile_edit_page_is_accessible(): void
    {
        $this->actingAsWithHousehold();

        $this->get('/profile')->assertOk();
    }

    public function test_user_can_update_profile(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->put('/profile', [
            'name'  => 'Nouveau Nom',
            'email' => $user->email,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id'   => $user->id,
            'name' => 'Nouveau Nom',
        ]);
    }

    public function test_user_can_change_password(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->put('/profile', [
            'name'                  => $user->name,
            'email'                 => $user->email,
            'password'              => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_profile_update_requires_name_and_email(): void
    {
        $this->actingAsWithHousehold();

        $this->put('/profile', [])->assertSessionHasErrors(['name', 'email']);
    }

    public function test_profile_update_requires_unique_email(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        $otherUser = User::factory()->create();

        $this->put('/profile', [
            'name'  => $user->name,
            'email' => $otherUser->email,
        ])->assertSessionHasErrors('email');
    }
}
