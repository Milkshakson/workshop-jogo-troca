<?php

namespace Database\Seeders;

use App\Models\ScoringRule;
use Illuminate\Database\Seeder;

class ScoringRuleSeeder extends Seeder
{
    public function run(): void
    {
        ScoringRule::upsert([
            ['id' => 1, 'min_remaining_tokens' => 3, 'max_remaining_tokens' => null, 'star_count' => 0, 'points' => 1],
            ['id' => 2, 'min_remaining_tokens' => 3, 'max_remaining_tokens' => null, 'star_count' => 1, 'points' => 2],
            ['id' => 3, 'min_remaining_tokens' => 3, 'max_remaining_tokens' => null, 'star_count' => 2, 'points' => 3],
            ['id' => 4, 'min_remaining_tokens' => 2, 'max_remaining_tokens' => 2, 'star_count' => 0, 'points' => 2],
            ['id' => 5, 'min_remaining_tokens' => 2, 'max_remaining_tokens' => 2, 'star_count' => 1, 'points' => 3],
            ['id' => 6, 'min_remaining_tokens' => 2, 'max_remaining_tokens' => 2, 'star_count' => 2, 'points' => 5],
            ['id' => 7, 'min_remaining_tokens' => 1, 'max_remaining_tokens' => 1, 'star_count' => 0, 'points' => 3],
            ['id' => 8, 'min_remaining_tokens' => 1, 'max_remaining_tokens' => 1, 'star_count' => 1, 'points' => 5],
            ['id' => 9, 'min_remaining_tokens' => 1, 'max_remaining_tokens' => 1, 'star_count' => 2, 'points' => 8],
            ['id' => 10, 'min_remaining_tokens' => 0, 'max_remaining_tokens' => 0, 'star_count' => 0, 'points' => 5],
            ['id' => 11, 'min_remaining_tokens' => 0, 'max_remaining_tokens' => 0, 'star_count' => 1, 'points' => 8],
            ['id' => 12, 'min_remaining_tokens' => 0, 'max_remaining_tokens' => 0, 'star_count' => 2, 'points' => 12],
        ], ['id'], ['min_remaining_tokens', 'max_remaining_tokens', 'star_count', 'points']);
    }
}
