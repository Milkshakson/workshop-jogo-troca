<?php

namespace Database\Factories;

use App\Models\GameMatch;
use App\Models\MatchTurn;
use App\Models\ParticipantType;
use App\Models\TurnActionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchTurn>
 */
class MatchTurnFactory extends Factory
{
    protected $model = MatchTurn::class;

    public function definition(): array
    {
        return [
            'match_id' => GameMatch::factory(),
            'turn_number' => fake()->numberBetween(1, 20),
            'participant_type_id' => ParticipantType::factory(),
            'turn_action_type_id' => TurnActionType::factory(),
            'action_data' => ['event' => fake()->word()],
        ];
    }
}
