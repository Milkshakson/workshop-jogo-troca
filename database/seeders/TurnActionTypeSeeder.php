<?php

namespace Database\Seeders;

use App\Models\TurnActionType;
use Illuminate\Database\Seeder;

class TurnActionTypeSeeder extends Seeder
{
    public function run(): void
    {
        TurnActionType::upsert([
            ['id' => 1, 'name' => 'Roll Dice', 'slug' => 'roll_dice'],
            ['id' => 2, 'name' => 'Trade', 'slug' => 'trade'],
            ['id' => 3, 'name' => 'Purchase Card', 'slug' => 'purchase_card'],
            ['id' => 4, 'name' => 'Return Tokens', 'slug' => 'return_tokens'],
        ], ['id'], ['name', 'slug']);
    }
}
