<?php
namespace Tests\Feature\Api\V1;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

}
