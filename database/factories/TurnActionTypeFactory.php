<?php

namespace Database\Factories;

use App\Models\TurnActionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TurnActionType>
 */
class TurnActionTypeFactory extends Factory
{
    protected $model = TurnActionType::class;

    public function definition(): array
    {
        $slug = fake()->unique()->slug(2);

        return [
            'name' => str($slug)->replace('-', ' ')->title()->value(),
            'slug' => str($slug)->replace('-', '_')->value(),
        ];
    }
}
