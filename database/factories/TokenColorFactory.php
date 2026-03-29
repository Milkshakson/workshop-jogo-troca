<?php

namespace Database\Factories;

use App\Models\TokenColor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TokenColor>
 */
class TokenColorFactory extends Factory
{
    protected $model = TokenColor::class;

    public function definition(): array
    {
        $name = fake()->unique()->safeColorName();

        return [
            'name' => str($name)->title()->value(),
            'slug' => str($name)->slug()->value(),
            'hex_code' => fake()->hexColor(),
        ];
    }
}
