<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tag>
 */
class TagFactory extends Factory
{
    protected $model = Tag::class;

    public function definition(): array
    {
        $colors = [
            '#EF4444', '#F97316', '#EAB308', '#22C55E',
            '#3B82F6', '#6366F1', '#A855F7', '#EC4899',
            '#14B8A6', '#84CC16', '#F43F5E', '#8B5CF6',
        ];

        return [
            'name' => fake()->word(),
            'color' => fake()->randomElement($colors),
        ];
    }
}
