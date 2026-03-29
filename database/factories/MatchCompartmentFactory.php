<?php

namespace Database\Factories;

use App\Models\GameMatch;
use App\Models\MatchCompartment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchCompartment>
 */
class MatchCompartmentFactory extends Factory
{
    protected $model = MatchCompartment::class;

    public function definition(): array
    {
        return [
            'match_id' => GameMatch::factory(),
            'position' => fake()->numberBetween(1, 4),
            'is_star_bonus_active' => false,
        ];
    }
}
