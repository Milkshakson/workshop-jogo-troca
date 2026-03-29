<?php

use App\Models\GameMatch;
use App\Models\MatchStatus;
use App\Models\PlayerRank;
use App\Models\User;
use Database\Seeders\MatchStatusSeeder;
use Database\Seeders\PlayerRankSeeder;

it('renders the arena dashboard for an authenticated user', function () {
    $this->seed([PlayerRankSeeder::class, MatchStatusSeeder::class]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/arena')
        ->assertSuccessful();
});

it('displays the player username on the dashboard', function () {
    $this->seed([PlayerRankSeeder::class, MatchStatusSeeder::class]);

    $user = User::factory()->create([
        'username' => 'capitao_neon',
    ]);

    $this->actingAs($user)
        ->get('/arena')
        ->assertSee('capitao_neon');
});

it('displays the player rank based on xp', function () {
    $this->seed([PlayerRankSeeder::class, MatchStatusSeeder::class]);

    $user = User::factory()->create([
        'total_xp' => 1600,
        'player_rank_id' => PlayerRank::firstWhere('slug', 'bronze')?->id,
    ]);

    $this->actingAs($user)
        ->get('/arena')
        ->assertSee('Gold');
});

it('shows the new match button', function () {
    $this->seed([PlayerRankSeeder::class, MatchStatusSeeder::class]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/arena')
        ->assertSee('Nova Partida');
});

it('shows the resume match button when an in progress match exists', function () {
    $this->seed([PlayerRankSeeder::class, MatchStatusSeeder::class]);

    $user = User::factory()->create();

    GameMatch::factory()->create([
        'user_id' => $user->id,
        'match_status_id' => MatchStatus::firstWhere('slug', 'in_progress')?->id,
    ]);

    $this->actingAs($user)
        ->get('/arena')
        ->assertSee('Retomar Partida');
});

it('does not show the resume match button when there is no active match', function () {
    $this->seed([PlayerRankSeeder::class, MatchStatusSeeder::class]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/arena')
        ->assertDontSee('Retomar Partida');
});

it('redirects an unauthenticated user to login', function () {
    $this->get('/arena')
        ->assertRedirect(route('login'));
});
