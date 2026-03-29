<?php

namespace Database\Factories;

use App\Models\QuotationCard;
use App\Models\QuotationCardTrade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuotationCardTrade>
 */
class QuotationCardTradeFactory extends Factory
{
    protected $model = QuotationCardTrade::class;

    public function definition(): array
    {
        return [
            'quotation_card_id' => QuotationCard::factory(),
            'sort_order' => fake()->numberBetween(1, 5),
        ];
    }
}
