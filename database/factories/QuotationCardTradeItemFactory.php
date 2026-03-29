<?php

namespace Database\Factories;

use App\Models\QuotationCardTrade;
use App\Models\QuotationCardTradeItem;
use App\Models\TokenColor;
use App\Models\TradeSide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuotationCardTradeItem>
 */
class QuotationCardTradeItemFactory extends Factory
{
    protected $model = QuotationCardTradeItem::class;

    public function definition(): array
    {
        return [
            'quotation_card_trade_id' => QuotationCardTrade::factory(),
            'trade_side_id' => TradeSide::factory(),
            'token_color_id' => TokenColor::factory(),
            'quantity' => fake()->numberBetween(1, 4),
        ];
    }
}
