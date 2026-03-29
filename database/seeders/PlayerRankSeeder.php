<?php

namespace Database\Seeders;

use App\Models\PlayerRank;
use Illuminate\Database\Seeder;

class PlayerRankSeeder extends Seeder
{
    public function run(): void
    {
        PlayerRank::upsert([
            ['id' => 1, 'name' => 'Bronze', 'slug' => 'bronze', 'min_xp' => 0, 'sort_order' => 1],
            ['id' => 2, 'name' => 'Silver', 'slug' => 'silver', 'min_xp' => 500, 'sort_order' => 2],
            ['id' => 3, 'name' => 'Gold', 'slug' => 'gold', 'min_xp' => 1500, 'sort_order' => 3],
            ['id' => 4, 'name' => 'Platinum', 'slug' => 'platinum', 'min_xp' => 3500, 'sort_order' => 4],
            ['id' => 5, 'name' => 'Diamond', 'slug' => 'diamond', 'min_xp' => 7000, 'sort_order' => 5],
        ], ['id'], ['name', 'slug', 'min_xp', 'sort_order']);
    }
}
