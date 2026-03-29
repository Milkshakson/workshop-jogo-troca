<?php

namespace Database\Seeders;

use App\Models\MatchResultType;
use Illuminate\Database\Seeder;

class MatchResultTypeSeeder extends Seeder
{
    public function run(): void
    {
        MatchResultType::upsert([
            ['id' => 1, 'name' => 'Player Win', 'slug' => 'player_win'],
            ['id' => 2, 'name' => 'AI Win', 'slug' => 'ai_win'],
            ['id' => 3, 'name' => 'Draw', 'slug' => 'draw'],
        ], ['id'], ['name', 'slug']);
    }
}
