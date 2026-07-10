<?php

namespace Database\Factories;

use App\Models\Subtask;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subtask>
 */
class SubtaskFactory extends Factory
{
    protected $model = Subtask::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(fake()->numberBetween(2, 6)),
            'is_completed' => fake()->boolean(30),
        ];
    }
}
