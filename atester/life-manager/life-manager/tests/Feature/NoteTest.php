<?php

namespace Tests\Feature;

use App\Models\Note;
use Tests\TestCase;

class NoteTest extends TestCase
{
    public function test_user_can_create_note(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/notes', [
            'title'   => 'Ma première note',
            'content' => 'Contenu de la note',
        ])->assertRedirect();

        $this->assertDatabaseHas('notes', [
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'title'        => 'Ma première note',
        ]);
    }

    public function test_note_creation_requires_title(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/notes', ['content' => 'Contenu'])->assertSessionHasErrors('title');
    }

    public function test_user_can_update_note(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $note = Note::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->put("/notes/{$note->id}", [
            'title'   => 'Titre modifié',
            'content' => 'Nouveau contenu',
        ])->assertRedirect();

        $this->assertDatabaseHas('notes', ['id' => $note->id, 'title' => 'Titre modifié']);
    }

    public function test_user_can_delete_note(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $note = Note::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->delete("/notes/{$note->id}")->assertRedirect();

        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_user_can_toggle_pin(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $note = Note::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'is_pinned'    => false,
        ]);

        $this->patch("/notes/{$note->id}/pin")->assertRedirect();

        $this->assertDatabaseHas('notes', ['id' => $note->id, 'is_pinned' => true]);
    }

    public function test_user_cannot_update_note_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $note = Note::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->put("/notes/{$note->id}", ['title' => 'Hack'])->assertStatus(403);
    }

    public function test_user_cannot_delete_note_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $note = Note::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->delete("/notes/{$note->id}")->assertStatus(403);
    }
}
