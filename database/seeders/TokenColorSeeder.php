<?php

namespace Database\Seeders;

use App\Models\TokenColor;
use Illuminate\Database\Seeder;

class TokenColorSeeder extends Seeder
{
    public function run(): void
    {
        TokenColor::upsert([
            ['id' => 1, 'name' => 'Red', 'slug' => 'red', 'hex_code' => '#EF4444'],
            ['id' => 2, 'name' => 'Green', 'slug' => 'green', 'hex_code' => '#22C55E'],
            ['id' => 3, 'name' => 'White', 'slug' => 'white', 'hex_code' => '#F8FAFC'],
            ['id' => 4, 'name' => 'Yellow', 'slug' => 'yellow', 'hex_code' => '#EAB308'],
            ['id' => 5, 'name' => 'Blue', 'slug' => 'blue', 'hex_code' => '#3B82F6'],
        ], ['id'], ['name', 'slug', 'hex_code']);
    }
}
