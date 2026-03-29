<?php

namespace Database\Seeders;

use App\Models\ParticipantType;
use Illuminate\Database\Seeder;

class ParticipantTypeSeeder extends Seeder
{
    public function run(): void
    {
        ParticipantType::upsert([
            ['id' => 1, 'name' => 'Player', 'slug' => 'player'],
            ['id' => 2, 'name' => 'AI', 'slug' => 'ai'],
        ], ['id'], ['name', 'slug']);
    }
}
