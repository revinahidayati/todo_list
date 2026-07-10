<?php

namespace Database\Factories;

use App\Models\TaskList;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TaskList>
 */
class TaskListFactory extends Factory
{
    protected $model = TaskList::class;

    public function definition(): array
    {
        $colors = [
            '#7DD3FC', '#F87171', '#A78BFA', '#34D399', '#FBBF24',
            '#FB923C', '#E879F9', '#2DD4BF', '#FCD34D', '#6EE7B7',
        ];

        return [
            'name' => fake()->word(),
            'color' => fake()->randomElement($colors),
        ];
    }
}
