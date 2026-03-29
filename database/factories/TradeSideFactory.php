<?php

namespace Database\Factories;

use App\Models\TradeSide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TradeSide>
 */
class TradeSideFactory extends Factory
{
    protected $model = TradeSide::class;

    public function definition(): array
    {
        $slug = fake()->unique()->word();

        return [
            'name' => str($slug)->title()->value(),
            'slug' => str($slug)->slug()->value(),
        ];
    }
}
