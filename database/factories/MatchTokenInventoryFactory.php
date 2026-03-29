<?php

namespace Database\Factories;

use App\Models\GameMatch;
use App\Models\MatchTokenInventory;
use App\Models\ParticipantType;
use App\Models\TokenColor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchTokenInventory>
 */
class MatchTokenInventoryFactory extends Factory
{
    protected $model = MatchTokenInventory::class;

    public function definition(): array
    {
        return [
            'match_id' => GameMatch::factory(),
            'participant_type_id' => ParticipantType::factory(),
            'token_color_id' => TokenColor::factory(),
            'quantity' => 0,
        ];
    }
}
