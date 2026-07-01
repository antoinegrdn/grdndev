<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Database\Factories\TaskFactory;
use Tests\TestCase;

class TaskTest extends TestCase
{
    public function test_user_can_create_task(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $this->post('/tasks', [
            'title'    => 'Faire la vaisselle',
            'type'     => 'adulte',
            'priority' => 'medium',
        ])->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'household_id' => $household->id,
            'title'        => 'Faire la vaisselle',
            'status'       => 'pending',
        ]);
    }

    public function test_task_creation_requires_title(): void
    {
        $this->actingAsWithHousehold();

        $this->post('/tasks', [
            'type'     => 'adulte',
            'priority' => 'medium',
        ])->assertSessionHasErrors('title');
    }

    public function test_user_can_toggle_task_status(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $task = Task::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'status'       => 'pending',
        ]);

        $this->patch("/tasks/{$task->id}/toggle")->assertRedirect();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'in_progress']);
    }

    public function test_toggle_cycles_through_all_statuses(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $task = Task::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'status'       => 'in_progress',
        ]);

        $this->patch("/tasks/{$task->id}/toggle");
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'done']);

        $this->patch("/tasks/{$task->id}/toggle");
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'pending']);
    }

    public function test_user_can_delete_own_task(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();

        $task = Task::factory()->create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
        ]);

        $this->delete("/tasks/{$task->id}")->assertRedirect();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_user_cannot_toggle_task_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $task = Task::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->patch("/tasks/{$task->id}/toggle")->assertStatus(403);
    }

    public function test_user_cannot_delete_task_from_another_household(): void
    {
        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $task = Task::factory()->create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
        ]);

        $this->delete("/tasks/{$task->id}")->assertStatus(403);
    }
}
