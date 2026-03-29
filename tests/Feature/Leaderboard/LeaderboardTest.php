<?php

use App\Models\GameMatch;
use App\Models\MatchResultType;
use App\Models\MatchStatus;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createCompletedLeaderboardMatch(User $user, string $resultSlug = 'player_win'): GameMatch
{
    return GameMatch::factory()->create([
        'user_id' => $user->id,
        'match_status_id' => MatchStatus::query()->completed()->valueOrFail('id'),
        'match_result_type_id' => MatchResultType::query()->where('slug', $resultSlug)->valueOrFail('id'),
        'completed_at' => now(),
    ]);
}

it('renders the leaderboard page for an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('leaderboard'))
        ->assertSuccessful()
        ->assertSee('Leaderboard TROCA');
});

it('sorts players by total xp descending', function () {
    $currentUser = User::factory()->create([
        'username' => 'jogador_atual',
        'total_xp' => 50,
    ]);

    User::factory()->create([
        'username' => 'piloto_alpha',
        'total_xp' => 3000,
    ]);
    User::factory()->create([
        'username' => 'piloto_beta',
        'total_xp' => 2000,
    ]);
    User::factory()->create([
        'username' => 'piloto_gamma',
        'total_xp' => 1000,
    ]);

    $this->actingAs($currentUser)
        ->get(route('leaderboard'))
        ->assertSuccessful()
        ->assertSeeInOrder([
            'piloto_alpha',
            'piloto_beta',
            'piloto_gamma',
        ]);
});

it('visually marks the current player row', function () {
    $currentUser = User::factory()->create([
        'username' => 'marcado_atual',
        'total_xp' => 1800,
    ]);

    $response = $this->actingAs($currentUser)->get(route('leaderboard'));

    $response->assertSuccessful()
        ->assertSee('Você')
        ->assertSee('data-current-player="true"', false);

    expect($response->getContent())->toMatch('/data-current-player="true".*?data-player-username="marcado_atual"/s');
});

it('shows the correct completed match and win counts', function () {
    $currentUser = User::factory()->create();
    $trackedUser = User::factory()->create([
        'username' => 'contador_tatico',
        'total_xp' => 900,
    ]);

    createCompletedLeaderboardMatch($trackedUser, 'player_win');
    createCompletedLeaderboardMatch($trackedUser, 'player_win');
    createCompletedLeaderboardMatch($trackedUser, 'ai_win');
    GameMatch::factory()->create([
        'user_id' => $trackedUser->id,
        'match_status_id' => MatchStatus::query()->inProgress()->valueOrFail('id'),
        'match_result_type_id' => null,
        'completed_at' => null,
    ]);

    $response = $this->actingAs($currentUser)->get(route('leaderboard'));

    $response->assertSuccessful()
        ->assertSee('contador_tatico')
        ->assertSee('3 partidas')
        ->assertSee('2 vitórias');

    expect($response->getContent())->toMatch('/data-player-username="contador_tatico".*?data-completed-matches="3".*?data-total-wins="2"/s');
});

it('paginates the leaderboard results', function () {
    $currentUser = User::factory()->create([
        'username' => 'piloto_logado',
        'total_xp' => 0,
    ]);

    foreach (range(1, 21) as $position) {
        User::factory()->create([
            'username' => sprintf('ranking_%02d', $position),
            'total_xp' => 2200 - ($position * 10),
        ]);
    }

    $this->actingAs($currentUser)
        ->get(route('leaderboard'))
        ->assertSuccessful()
        ->assertDontSee('ranking_21');

    $this->actingAs($currentUser)
        ->get(route('leaderboard', ['page' => 2]))
        ->assertSuccessful()
        ->assertSee('ranking_21');
});

it('handles users with zero completed matches', function () {
    $currentUser = User::factory()->create();
    $userWithoutMatches = User::factory()->create([
        'username' => 'zero_match',
        'total_xp' => 10,
    ]);

    $response = $this->actingAs($currentUser)->get(route('leaderboard'));

    $response->assertSuccessful()
        ->assertSee('zero_match')
        ->assertSee('0 partidas')
        ->assertSee('0 vitórias');

    expect($response->getContent())->toMatch('/data-player-username="zero_match".*?data-completed-matches="0".*?data-total-wins="0"/s');
});
