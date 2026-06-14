<?php

namespace Tests\Feature;

use App\Models\EmergencyContact;
use Tests\TestCase;

class ContactTest extends TestCase
{
    public function test_user_can_create_contact(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/contacts', [
            'name'         => 'Dr Dupont',
            'phone'        => '0612345678',
            'relationship' => 'médecin',
        ])->assertRedirect();

        $this->assertDatabaseHas('emergency_contacts', [
            'household_id' => $household->id,
            'name'         => 'Dr Dupont',
            'phone'        => '0612345678',
        ]);
    }

    public function test_contact_creation_requires_name_and_phone(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/contacts', ['relationship' => 'ami'])
            ->assertSessionHasErrors(['name', 'phone']);
    }

    public function test_user_can_update_contact(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $contact = EmergencyContact::factory()->create([
            'household_id' => $household->id,
        ]);

        $this->put("/contacts/{$contact->id}", [
            'name'  => 'Nom modifié',
            'phone' => '0700000000',
        ])->assertRedirect();

        $this->assertDatabaseHas('emergency_contacts', [
            'id'   => $contact->id,
            'name' => 'Nom modifié',
        ]);
    }

    public function test_user_can_delete_contact(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $contact = EmergencyContact::factory()->create([
            'household_id' => $household->id,
        ]);

        $this->delete("/contacts/{$contact->id}")->assertRedirect();

        $this->assertDatabaseMissing('emergency_contacts', ['id' => $contact->id]);
    }

    public function test_user_cannot_update_contact_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $contact = EmergencyContact::factory()->create([
            'household_id' => $otherHousehold->id,
        ]);

        $this->put("/contacts/{$contact->id}", [
            'name'  => 'Hack',
            'phone' => '0600000000',
        ])->assertStatus(403);
    }

    public function test_user_cannot_delete_contact_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $contact = EmergencyContact::factory()->create([
            'household_id' => $otherHousehold->id,
        ]);

        $this->delete("/contacts/{$contact->id}")->assertStatus(403);
    }
}
