<?php
namespace Tests\Feature\Api\V2;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_get_list_of_tasks()
    {
        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        Task::factory()->count(5)->create([
            "user_id" => $user->id,
        ]);

        //Act
        $response = $this->getJson('/api/v2/tasks');

        //Assert
        $response->assertOk();
        $response->assertJsonCount(5, 'data');
        $response->assertJsonStructure([
            'data' => [
                ['id', 'name', 'is_completed'],
            ],
        ]);
    }

    public function test_user_can_get_single_task(): void
    {
        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        $task = Task::factory()->create(["user_id" => $user->id]);

        //Act
        $response = $this->getJson('/api/v2/tasks/' . $task->id);

        //Assert
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => ['id', 'name', 'is_completed'],
        ]);

        $response->assertJson([
            'data' => [
                'id'           => $task->id,
                'name'         => $task->name,
                'is_completed' => $task->is_completed,
            ],
        ]);
    }

    public function test_user_can_create_a_task(): void
    {

        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        $data = [
            'name'         => 'Test Task',
            'is_completed' => false,
        ];

        //Act
        $response = $this->postJson('/api/v2/tasks', $data);

        //Assert
        $response->assertCreated();
        $response->assertJsonStructure([
            'data' => ['id', 'name', 'is_completed'],
        ]);
        $this->assertDatabaseHas('tasks', $data);
    }

    public function test_user_cannot_create_invalid_task(): void
    {
        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        $data = [
            'name' => '',
        ];

        //Act
        $response = $this->postJson('/api/v2/tasks', $data);

        //Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_user_can_update_task(): void
    {
        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        $task = Task::factory()->create(['user_id' => $user->id]);
        $data = [
            'name' => 'Updated Task',
        ];

        //Act
        $response = $this->putJson('/api/v2/tasks/' . $task->id, $data);

        //Assert
        $response->assertOk();
        $response->assertJsonFragment($data);

    }

    public function test_user_cannot_update_task_with_invalid_data(): void
    {
        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        $task = Task::factory()->create();
        $data = [
            'name' => '',
        ];

        //Act
        $response = $this->putJson('/api/v2/tasks/' . $task->id, $data);

        //Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_user_can_toggle_task_completion(): void
    {

        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        $task = Task::factory()->create([
            'user_id' => $user->id,
            'is_completed' => false,
        ]);

        //Act
        $response = $this->patchJson(
            '/api/v2/tasks/' . $task->id . '/complete',
            ['is_completed' => true]
        );

        //Assert
        $response->assertOk();
        $response->assertJsonFragment(['is_completed' => true]);
    }

    public function test_user_cannot_toggle_completed_with_invalid_data(): void
    {
        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        $task = Task::factory()->create();

        //Act
        $response = $this->patchJson(
            '/api/v2/tasks/' . $task->id . '/complete',
            ['is_completed' => 'yes']
        );

        //Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['is_completed']);
    }

    public function test_user_can_delete_task(): void
    {
        //Arrange
        $user = User::factory()->create();
        $this->actingAs($user);
        $task = Task::factory()->create(['user_id' => $user->id]);

        //Act
        $response = $this->deleteJson('/api/v2/tasks/' . $task->id);

        //Assert
        $response->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
