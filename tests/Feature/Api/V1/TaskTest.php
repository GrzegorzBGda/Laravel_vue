<?php
namespace Tests\Feature\Api\V1;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpParser\Node\Expr\FuncCall;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_get_list_of_tasks()
    {
        //Arrange
        Task::factory()->count(5)->create();

        //Act
        $response = $this->getJson('/api/v1/tasks');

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
        $task = Task::factory()->create();

        //Act
        $response = $this->getJson('/api/v1/tasks/' . $task->id);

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
        $data = [
            'name'         => 'Test Task',
            'is_completed' => false,
        ];

        //Act
        $response = $this->postJson('/api/v1/tasks', $data);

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
        $data = [
            'name'         => '',
            'is_completed' => null,
        ];

        //Act
        $response = $this->postJson('/api/v1/tasks', $data);

        //Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'is_completed']);
    }

    public function test_user_can_update_task(): void
    {
        //Arrange
        $task = Task::factory()->create();
        $data = [
            'name'         => 'Updated Task',
            'is_completed' => true,
        ];

        //Act
        $response = $this->putJson('/api/v1/tasks/' . $task->id, $data);

        //Assert
        $response->assertOk();
        $response->assertJsonFragment($data);

    }

    public function test_user_cannot_update_task_with_invalid_data(): void
    {
        //Arrange
        $task = Task::factory()->create();
        $data = [
            'name'         => '',
            'is_completed' => null,
        ];

        //Act
        $response = $this->putJson('/api/v1/tasks/' . $task->id, $data);

        //Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'is_completed']);
    }

    public function test_user_can_toggle_task_completion(): void
    {

        //Arrange
        $task = Task::factory()->create(
            ['is_completed' => false]
        );

        //Act
        $response = $this->patchJson(
            '/api/v1/tasks/' . $task->id . '/complete',
            ['is_completed' => true]
        );

        //Assert
        $response->assertOk();
        $response->assertJsonFragment(['is_completed' => true]);
    }


    public function test_user_cannot_toggle_completed_with_invalid_data(): void 
    {
        //Arrange
        $task = Task::factory()->create();
        
        //Act
        $response = $this->patchJson(
            '/api/v1/tasks/' . $task->id . '/complete',
            ['is_completed' => 'yes']
        );

        //Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['is_completed']);
    }
    
    public function test_user_can_delete_task(): void
    {
        //Arrange
        $task = Task::factory()->create();

        //Act
        $response = $this->deleteJson('/api/v1/tasks/' . $task->id);

        //Assert
        $response->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
