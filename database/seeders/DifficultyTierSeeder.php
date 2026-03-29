<?php

namespace Database\Seeders;

use App\Models\DifficultyTier;
use Illuminate\Database\Seeder;

class DifficultyTierSeeder extends Seeder
{
    public function run(): void
    {
        DifficultyTier::upsert([
            ['id' => 1, 'name' => 'Padrão Primário', 'slug' => 'padrao-primario', 'description' => 'Objetivo de entrada com trocas previsíveis.', 'star_count' => 1, 'base_xp_reward' => 100, 'win_bonus_xp' => 50, 'sort_order' => 1],
            ['id' => 2, 'name' => 'Cadeia Cruzada', 'slug' => 'cadeia-cruzada', 'description' => 'Exige leitura melhor das combinações intermediárias.', 'star_count' => 2, 'base_xp_reward' => 200, 'win_bonus_xp' => 100, 'sort_order' => 2],
            ['id' => 3, 'name' => 'Mestre do Caos', 'slug' => 'mestre-do-caos', 'description' => 'Maior pressão estratégica e recompensa máxima.', 'star_count' => 3, 'base_xp_reward' => 350, 'win_bonus_xp' => 150, 'sort_order' => 3],
        ], ['id'], ['name', 'slug', 'description', 'star_count', 'base_xp_reward', 'win_bonus_xp', 'sort_order']);
    }
}
