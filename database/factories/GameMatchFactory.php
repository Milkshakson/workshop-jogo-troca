<?php

namespace Database\Factories;

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchResultType;
use App\Models\MatchStatus;
use App\Models\ParticipantType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameMatch>
 */
class GameMatchFactory extends Factory
{
    protected $model = GameMatch::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'difficulty_tier_id' => DifficultyTier::factory(),
            'match_status_id' => MatchStatus::factory(),
            'match_result_type_id' => null,
            'current_turn_number' => 0,
            'current_participant_type_id' => ParticipantType::factory(),
            'has_acted_this_turn' => false,
            'player_score' => 0,
            'ai_score' => 0,
            'player_cards_purchased' => 0,
            'ai_cards_purchased' => 0,
            'compartments_emptied' => 0,
            'xp_earned' => 0,
            'started_at' => null,
            'completed_at' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'match_result_type_id' => MatchResultType::factory(),
            'completed_at' => now(),
        ]);
    }
}
