<?php

namespace Database\Factories;

use App\Models\ParticipantType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ParticipantType>
 */
class ParticipantTypeFactory extends Factory
{
    protected $model = ParticipantType::class;

    public function definition(): array
    {
        $slug = fake()->unique()->word();

        return [
            'name' => str($slug)->title()->value(),
            'slug' => str($slug)->slug()->value(),
        ];
    }
}
