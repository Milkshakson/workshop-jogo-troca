<?php

namespace Database\Factories;

use App\Models\MatchResultType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchResultType>
 */
class MatchResultTypeFactory extends Factory
{
    protected $model = MatchResultType::class;

    public function definition(): array
    {
        $slug = fake()->unique()->slug(2);

        return [
            'name' => str($slug)->replace('-', ' ')->title()->value(),
            'slug' => str($slug)->replace('-', '_')->value(),
        ];
    }
}
