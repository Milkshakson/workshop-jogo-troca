<?php

namespace Database\Seeders;

use App\Models\TradeSide;
use Illuminate\Database\Seeder;

class TradeSideSeeder extends Seeder
{
    public function run(): void
    {
        TradeSide::upsert([
            ['id' => 1, 'name' => 'Left', 'slug' => 'left'],
            ['id' => 2, 'name' => 'Right', 'slug' => 'right'],
        ], ['id'], ['name', 'slug']);
    }
}
