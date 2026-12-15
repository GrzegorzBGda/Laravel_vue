<?php
namespace Database\Factories;

use App\Models\Priority;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'         => $this->faker->sentence(),
            'is_completed' => $this->faker->boolean(),
        ];
    }

    public function withPriority(): static
    {
        return $this->state(fn(array $attributes) => [
            'priority_id' => Priority::pluck('id')->random(),
        ]);
    }

    public function withRandomPriority(): static
    {
        return $this->state(fn(array $attributes) => [
            'priority_id' => rand(0, 1) === 0 ? null : Priority::pluck('id')->random(),
        ]);
    }
}
