<?php

namespace Database\Factories;

use App\Models\DifficultyTier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DifficultyTier>
 */
class DifficultyTierFactory extends Factory
{
    protected $model = DifficultyTier::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => str($name)->title()->value(),
            'slug' => str($name)->slug()->value(),
            'description' => fake()->sentence(),
            'star_count' => fake()->numberBetween(1, 3),
            'base_xp_reward' => fake()->numberBetween(100, 500),
            'win_bonus_xp' => fake()->numberBetween(0, 200),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
