<?php

namespace Database\Factories;

use App\Models\PlayerRank;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlayerRank>
 */
class PlayerRankFactory extends Factory
{
    protected $model = PlayerRank::class;

    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [
            'name' => str($name)->title()->value(),
            'slug' => str($name)->slug()->value(),
            'min_xp' => fake()->numberBetween(0, 10000),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
