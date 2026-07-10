<?php

namespace Database\Factories;

use App\Models\StickyNote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StickyNote>
 */
class StickyNoteFactory extends Factory
{
    protected $model = StickyNote::class;

    public function definition(): array
    {
        $pastelColors = [
            '#FEF3C7', '#DBEAFE', '#D1FAE5', '#FCE7F3',
            '#E0E7FF', '#FFEDD5', '#F3E8FF', '#CFFAFE',
            '#ECFCCB', '#FEE2E2',
        ];

        return [
            'title' => fake()->sentence(fake()->numberBetween(2, 4)),
            'content' => fake()->boolean(80) ? fake()->paragraph(fake()->numberBetween(1, 3)) : null,
            'color' => fake()->randomElement($pastelColors),
            'position' => [
                'x' => fake()->numberBetween(0, 800),
                'y' => fake()->numberBetween(0, 600),
            ],
        ];
    }
}
