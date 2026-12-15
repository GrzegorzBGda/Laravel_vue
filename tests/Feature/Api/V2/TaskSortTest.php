<?php

namespace Tests\Feature\Api\V2;

use App\Models\Priority;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskSortTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_are_sorted_by_time_by_default(): void
    {
        $user = User::factory()->create();
        $older = Task::factory()->for($user)->create([
            'created_at' => now()->subHour(),
        ]);
        $newer = Task::factory()->for($user)->create([
            'created_at' => now(),
        ]);

        $response = $this->actingAs($user)->getJson('/api/v2/tasks');

        $response->assertOk();
        $this->assertEquals(
            [$newer->id, $older->id],
            collect($response->json('data'))->pluck('id')->all()
        );
    }

    public function test_tasks_are_sorted_by_time(): void
    {
        $user = User::factory()->create();
        $older = Task::factory()->for($user)->create([
            'created_at' => now()->subDay(),
        ]);
        $newer = Task::factory()->for($user)->create([
            'created_at' => now(),
        ]);

        $response = $this->actingAs($user)->getJson('/api/v2/tasks?sort_by=time');

        $response->assertOk();
        $this->assertEquals(
            [$newer->id, $older->id],
            collect($response->json('data'))->pluck('id')->all()
        );
    }

    public function test_tasks_are_sorted_by_name(): void
    {
        $user = User::factory()->create();
        Task::factory()->for($user)->create(['name' => 'Charlie']);
        Task::factory()->for($user)->create(['name' => 'Alpha']);
        Task::factory()->for($user)->create(['name' => 'Bravo']);

        $response = $this->actingAs($user)->getJson('/api/v2/tasks?sort_by=name');

        $response->assertOk();
        $this->assertEquals(
            ['Alpha', 'Bravo', 'Charlie'],
            collect($response->json('data'))->pluck('name')->all()
        );
    }

    public function test_tasks_are_sorted_by_name_descending(): void
    {
        $user = User::factory()->create();
        Task::factory()->for($user)->create(['name' => 'Charlie']);
        Task::factory()->for($user)->create(['name' => 'Alpha']);
        Task::factory()->for($user)->create(['name' => 'Bravo']);

        $response = $this->actingAs($user)->getJson('/api/v2/tasks?sort_by=name&sort_dir=desc');

        $response->assertOk();
        $this->assertEquals(
            ['Charlie', 'Bravo', 'Alpha'],
            collect($response->json('data'))->pluck('name')->all()
        );
    }

    public function test_tasks_are_sorted_by_time_ascending(): void
    {
        $user = User::factory()->create();
        $older = Task::factory()->for($user)->create([
            'created_at' => now()->subDay(),
        ]);
        $newer = Task::factory()->for($user)->create([
            'created_at' => now(),
        ]);

        $response = $this->actingAs($user)->getJson('/api/v2/tasks?sort_by=time&sort_dir=asc');

        $response->assertOk();
        $this->assertEquals(
            [$older->id, $newer->id],
            collect($response->json('data'))->pluck('id')->all()
        );
    }

    public function test_tasks_are_sorted_by_priority_descending(): void
    {
        $user = User::factory()->create();
        $low = Priority::whereName('low')->first();
        $high = Priority::whereName('high')->first();
        $medium = Priority::whereName('medium')->first();

        Task::factory()->for($user)->create(['priority_id' => $low->id]);
        Task::factory()->for($user)->create(['priority_id' => $high->id]);
        Task::factory()->for($user)->create(['priority_id' => $medium->id]);
        Task::factory()->for($user)->create(['priority_id' => null]);

        $response = $this->actingAs($user)->getJson('/api/v2/tasks?sort_by=priority&sort_dir=desc');

        $response->assertOk();
        $this->assertEquals(
            ['low', 'medium', 'high', null],
            collect($response->json('data'))->pluck('priority.name')->all()
        );
    }

    public function test_unknown_direction_falls_back_to_the_column_default(): void
    {
        $user = User::factory()->create();
        Task::factory()->for($user)->create(['name' => 'Charlie']);
        Task::factory()->for($user)->create(['name' => 'Alpha']);

        $response = $this->actingAs($user)->getJson('/api/v2/tasks?sort_by=name&sort_dir=sideways');

        $response->assertOk();
        $this->assertEquals(
            ['Alpha', 'Charlie'],
            collect($response->json('data'))->pluck('name')->all()
        );
    }

    public function test_unknown_sort_falls_back_to_time(): void
    {
        $user = User::factory()->create();
        $older = Task::factory()->for($user)->create([
            'name' => 'Alpha',
            'created_at' => now()->subDay(),
        ]);
        $newer = Task::factory()->for($user)->create([
            'name' => 'Zulu',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($user)->getJson('/api/v2/tasks?sort_by=unknown');

        $response->assertOk();
        $this->assertEquals(
            [$newer->id, $older->id],
            collect($response->json('data'))->pluck('id')->all()
        );
    }
}
