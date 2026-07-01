<?php

namespace Tests\Feature;

use App\Models\Reminder;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    public function test_user_can_create_reminder(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/reminders', [
            'title'     => 'Payer la facture',
            'type'      => 'facture',
            'remind_at' => now()->addDays(7)->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $this->assertDatabaseHas('reminders', [
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'title'        => 'Payer la facture',
        ]);
    }

    public function test_reminder_creation_requires_title(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/reminders', [
            'type'      => 'facture',
            'remind_at' => now()->addDays(7)->format('Y-m-d'),
        ])->assertSessionHasErrors('title');
    }

    public function test_user_can_toggle_reminder(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $reminder = Reminder::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'is_done'      => false,
        ]);

        $this->patch("/reminders/{$reminder->id}/toggle")->assertRedirect();

        $this->assertDatabaseHas('reminders', ['id' => $reminder->id, 'is_done' => true]);
    }

    public function test_user_can_delete_reminder(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $reminder = Reminder::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->delete("/reminders/{$reminder->id}")->assertRedirect();

        $this->assertDatabaseMissing('reminders', ['id' => $reminder->id]);
    }

    public function test_user_cannot_toggle_reminder_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $reminder = Reminder::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->patch("/reminders/{$reminder->id}/toggle")->assertStatus(403);
    }

    public function test_user_cannot_delete_reminder_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $reminder = Reminder::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->delete("/reminders/{$reminder->id}")->assertStatus(403);
    }
}
