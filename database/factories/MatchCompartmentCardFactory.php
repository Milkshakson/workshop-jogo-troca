<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\MatchCompartment;
use App\Models\MatchCompartmentCard;
use App\Models\ParticipantType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchCompartmentCard>
 */
class MatchCompartmentCardFactory extends Factory
{
    protected $model = MatchCompartmentCard::class;

    public function definition(): array
    {
        return [
            'match_compartment_id' => MatchCompartment::factory(),
            'card_id' => Card::factory(),
            'position' => fake()->numberBetween(1, 5),
            'is_purchased' => false,
            'purchased_by_participant_type_id' => null,
            'points_scored' => null,
            'purchased_at' => null,
        ];
    }

    public function purchased(): static
    {
        return $this->state(fn () => [
            'is_purchased' => true,
            'purchased_by_participant_type_id' => ParticipantType::factory(),
            'points_scored' => fake()->numberBetween(1, 12),
            'purchased_at' => now(),
        ]);
    }
}
