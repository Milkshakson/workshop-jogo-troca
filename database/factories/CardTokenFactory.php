<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\CardToken;
use App\Models\TokenColor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CardToken>
 */
class CardTokenFactory extends Factory
{
    protected $model = CardToken::class;

    public function definition(): array
    {
        return [
            'card_id' => Card::factory(),
            'token_color_id' => TokenColor::factory(),
            'quantity' => fake()->numberBetween(1, 5),
        ];
    }
}
