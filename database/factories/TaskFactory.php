<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $priorities = ['low', 'medium', 'high'];
        $statuses = ['pending', 'in_progress', 'completed'];
        $reminders = ['none', 'on_day', '1_hour_before', '1_day_before', 'custom'];
        $repeats = ['none', 'daily', 'weekly', 'monthly', 'yearly'];

        $hasDueDate = fake()->boolean(70);

        return [
            'title' => fake()->sentence(3),
            'description' => fake()->boolean(60) ? fake()->paragraph() : null,
            'priority' => fake()->randomElement($priorities),
            'status' => fake()->randomElement($statuses),
            'due_date' => $hasDueDate ? fake()->dateTimeBetween('-1 week', '+2 weeks')->format('Y-m-d') : null,
            'due_time' => $hasDueDate && fake()->boolean(50) ? fake()->time('H:i') : null,
            'reminder' => fake()->randomElement($reminders),
            'repeat' => fake()->randomElement($repeats),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }

    public function highPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 'high',
        ]);
    }

    public function dueToday(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => now()->format('Y-m-d'),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => now()->subDays(fake()->numberBetween(1, 5))->format('Y-m-d'),
            'status' => 'pending',
        ]);
    }
}
