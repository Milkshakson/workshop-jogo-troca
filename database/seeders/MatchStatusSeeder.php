<?php

namespace Database\Seeders;

use App\Models\MatchStatus;
use Illuminate\Database\Seeder;

class MatchStatusSeeder extends Seeder
{
    public function run(): void
    {
        MatchStatus::upsert([
            ['id' => 1, 'name' => 'Pending', 'slug' => 'pending'],
            ['id' => 2, 'name' => 'In Progress', 'slug' => 'in_progress'],
            ['id' => 3, 'name' => 'Completed', 'slug' => 'completed'],
            ['id' => 4, 'name' => 'Abandoned', 'slug' => 'abandoned'],
        ], ['id'], ['name', 'slug']);
    }
}
