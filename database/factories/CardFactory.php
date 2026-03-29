<?php

namespace Database\Factories;

use App\Models\Card;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Card>
 */
class CardFactory extends Factory
{
    protected $model = Card::class;

    public function definition(): array
    {
        return [
            'number' => fake()->unique()->numberBetween(1, 999),
            'star_count' => fake()->numberBetween(0, 2),
        ];
    }
}
