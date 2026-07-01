<?php

namespace Tests\Feature;

use App\Models\Event;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    public function test_user_can_create_event(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/calendar', [
            'title'    => 'Rendez-vous médecin',
            'category' => 'rdv_medical',
            'start_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $this->assertDatabaseHas('events', [
            'household_id' => $household->id,
            'title'        => 'Rendez-vous médecin',
            'category'     => 'rdv_medical',
        ]);
    }

    public function test_event_creation_requires_title_and_category(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/calendar', [
            'start_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors(['title', 'category']);
    }

    public function test_user_can_update_event(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $event = Event::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->put("/calendar/{$event->id}", [
            'title'    => 'Titre modifié',
            'category' => 'autre',
            'start_at' => now()->addDays(5)->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Titre modifié']);
    }

    public function test_user_can_delete_event(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $event = Event::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->delete("/calendar/{$event->id}")->assertRedirect();

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_user_cannot_update_event_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $event = Event::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->put("/calendar/{$event->id}", [
            'title'    => 'Hack',
            'category' => 'autre',
            'start_at' => now()->addDays(1)->format('Y-m-d H:i:s'),
        ])->assertStatus(403);
    }

    public function test_user_cannot_delete_event_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $event = Event::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->delete("/calendar/{$event->id}")->assertStatus(403);
    }
}
