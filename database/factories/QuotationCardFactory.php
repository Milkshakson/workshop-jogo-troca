<?php

namespace Database\Factories;

use App\Models\QuotationCard;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuotationCard>
 */
class QuotationCardFactory extends Factory
{
    protected $model = QuotationCard::class;

    public function definition(): array
    {
        return [
            'number' => fake()->unique()->numberBetween(1, 999),
            'name' => 'Cotacao '.fake()->unique()->numberBetween(1, 999),
            'description' => fake()->sentence(),
        ];
    }
}
