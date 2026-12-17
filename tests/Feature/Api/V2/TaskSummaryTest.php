<?php
namespace Tests\Feature\Api\V2;

use App\Models\Priority;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class TaskSummaryTest extends TestCase
{
    use RefreshDatabase;

    private function createTask(User $user, array $overrides = [])
    {
        return Task::factory()->create(array_merge([
            'user_id' => $user->id,
        ], $overrides));
    }

    private function summaryNames(TestResponse $response): array
    {
        $json = $response->json();

        if (! is_array($json) || array_is_list($json)) {
            return [];
        }

        return collect($json['uncompleted'] ?? [])
            ->merge($json['completed'] ?? [])
            ->pluck('name')
            ->all();
    }

    public function test_it_returns_all_tasks_without_a_due_date_filter(): void
    {
        $user = User::factory()->create();

        $this->createTask($user, ['name' => 'Overdue Task', 'due_date' => now()->subDay()]);
        $this->createTask($user, ['name' => 'Future Task', 'due_date' => now()->addWeek()]);
        $this->createTask($user, ['name' => 'Undated Task', 'due_date' => null]);

        $response = $this->actingAs($user)->getJson('/api/v2/summaries');

        $response->assertOk();
        $this->assertEqualsCanonicalizing(
            ['Overdue Task', 'Future Task', 'Undated Task'],
            $this->summaryNames($response)
        );
    }

    public function test_it_filters_tasks_due_today_like_the_task_list(): void
    {
        $user = User::factory()->create();

        $this->createTask($user, ['name' => 'Today Task', 'due_date' => now()]);
        $this->createTask($user, ['name' => 'Undated Task', 'due_date' => null]);
        $this->createTask($user, ['name' => 'Tomorrow Task', 'due_date' => now()->addDay()]);

        $response = $this->actingAs($user)->getJson('/api/v2/summaries?due_date=today');

        $response->assertOk();
        $this->assertEqualsCanonicalizing(
            ['Today Task', 'Undated Task'],
            $this->summaryNames($response)
        );
    }

    public function test_it_filters_overdue_tasks(): void
    {
        $user = User::factory()->create();

        $this->createTask($user, ['name' => 'Overdue Task', 'due_date' => now()->subDay()]);
        $this->createTask($user, ['name' => 'Today Task', 'due_date' => now()]);
        $this->createTask($user, ['name' => 'Undated Task', 'due_date' => null]);

        $response = $this->actingAs($user)->getJson('/api/v2/summaries?due_date=overdue');

        $response->assertOk();
        $this->assertEqualsCanonicalizing(['Overdue Task'], $this->summaryNames($response));
    }

    public function test_it_filters_tasks_due_in_the_next_three_days(): void
    {
        $user = User::factory()->create();

        $this->createTask($user, ['name' => 'Soon Task', 'due_date' => now()->addDays(2)]);
        $this->createTask($user, ['name' => 'Later Task', 'due_date' => now()->addDays(4)]);
        $this->createTask($user, ['name' => 'Undated Task', 'due_date' => null]);

        $response = $this->actingAs($user)->getJson('/api/v2/summaries?due_date=next3d');

        $response->assertOk();
        $this->assertEqualsCanonicalizing(['Soon Task'], $this->summaryNames($response));
    }

    public function test_it_filters_tasks_due_in_the_next_week(): void
    {
        $user = User::factory()->create();

        $this->createTask($user, ['name' => 'This Week Task', 'due_date' => now()->addDays(5)]);
        $this->createTask($user, ['name' => 'Later Task', 'due_date' => now()->addDays(8)->startOfDay()]);
        $this->createTask($user, ['name' => 'Undated Task', 'due_date' => null]);

        $response = $this->actingAs($user)->getJson('/api/v2/summaries?due_date=nextweek');

        $response->assertOk();
        $this->assertEqualsCanonicalizing(['This Week Task'], $this->summaryNames($response));
    }

    public function test_summary_includes_due_date_and_priority_instead_of_created_at(): void
    {
        $user = User::factory()->create();
        $priority = Priority::whereName('high')->first();
        $dueDate = now()->addDay()->startOfSecond();

        $this->createTask($user, [
            'name'         => 'Dated Task',
            'is_completed' => false,
            'priority_id'  => $priority->id,
            'due_date'     => $dueDate,
        ]);

        $response = $this->actingAs($user)->getJson('/api/v2/summaries');

        $response->assertOk();

        $task = collect($response->json('uncompleted'))->firstWhere('name', 'Dated Task');

        $this->assertNotNull($task);
        $this->assertSame($dueDate->toJSON(), $task['due_date']);
        $this->assertSame($priority->id, $task['priority']['id']);
        $this->assertSame('high', $task['priority']['name']);
        $this->assertArrayNotHasKey('created_at', $task);
    }
}
