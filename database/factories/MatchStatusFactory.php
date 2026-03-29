<?php

namespace Database\Factories;

use App\Models\MatchStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchStatus>
 */
class MatchStatusFactory extends Factory
{
    protected $model = MatchStatus::class;

    public function definition(): array
    {
        $slug = fake()->unique()->slug(2);

        return [
            'name' => str($slug)->replace('-', ' ')->title()->value(),
            'slug' => $slug,
        ];
    }
}
