<?php

namespace Database\Factories;

use App\Models\ScoringRule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScoringRule>
 */
class ScoringRuleFactory extends Factory
{
    protected $model = ScoringRule::class;

    public function definition(): array
    {
        $min = fake()->numberBetween(0, 3);

        return [
            'min_remaining_tokens' => $min,
            'max_remaining_tokens' => $min === 3 ? null : $min,
            'star_count' => fake()->numberBetween(0, 2),
            'points' => fake()->numberBetween(1, 12),
        ];
    }
}
