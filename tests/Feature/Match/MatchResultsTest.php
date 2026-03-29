<?php

use App\Models\Card;
use App\Models\GameMatch;
use App\Models\MatchResultType;
use App\Models\MatchStatus;
use App\Models\ParticipantType;
use App\Models\TurnActionType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createCompletedResultsMatch(User $user, array $attributes = []): GameMatch
{
    $match = GameMatch::factory()->create([
        'user_id' => $user->id,
        'match_status_id' => MatchStatus::query()->completed()->valueOrFail('id'),
        'match_result_type_id' => $attributes['match_result_type_id'] ?? MatchResultType::query()->where('slug', 'player_win')->valueOrFail('id'),
        'player_score' => $attributes['player_score'] ?? 12,
        'ai_score' => $attributes['ai_score'] ?? 8,
        'player_cards_purchased' => $attributes['player_cards_purchased'] ?? 2,
        'ai_cards_purchased' => $attributes['ai_cards_purchased'] ?? 1,
        'xp_earned' => $attributes['xp_earned'] ?? 150,
        'completed_at' => $attributes['completed_at'] ?? now(),
    ]);

    $purchaseActionTypeId = TurnActionType::query()->where('slug', 'purchase_card')->valueOrFail('id');
    $playerParticipantId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $aiParticipantId = ParticipantType::query()->where('slug', 'ai')->valueOrFail('id');
    $cards = Card::query()->orderBy('number')->take(2)->get()->values();

    $match->turns()->createMany([
        [
            'turn_number' => 3,
            'participant_type_id' => $playerParticipantId,
            'turn_action_type_id' => $purchaseActionTypeId,
            'action_data' => [
                'card_id' => $cards[0]->id,
                'card_number' => $cards[0]->number,
                'points_scored' => 7,
                'remaining_tokens' => 1,
            ],
        ],
        [
            'turn_number' => 4,
            'participant_type_id' => $aiParticipantId,
            'turn_action_type_id' => $purchaseActionTypeId,
            'action_data' => [
                'card_id' => $cards[1]->id,
                'card_number' => $cards[1]->number,
                'points_scored' => 5,
                'remaining_tokens' => 2,
            ],
        ],
    ]);

    return $match->fresh();
}

it('renders the results page for a completed match', function () {
    $user = User::factory()->create();
    $match = createCompletedResultsMatch($user);

    $this->actingAs($user)
        ->get(route('arena.match.results', $match))
        ->assertSuccessful()
        ->assertSee('Resultado da Partida')
        ->assertSee('Jogar novamente');
});

it('shows the correct winner on the results page', function () {
    $user = User::factory()->create();
    $match = createCompletedResultsMatch($user, [
        'match_result_type_id' => MatchResultType::query()->where('slug', 'ai_win')->valueOrFail('id'),
    ]);

    $this->actingAs($user)
        ->get(route('arena.match.results', $match))
        ->assertSuccessful()
        ->assertSee('Vitória da IA');
});

it('shows the player and ai scores on the results page', function () {
    $user = User::factory()->create();
    $match = createCompletedResultsMatch($user, [
        'player_score' => 17,
        'ai_score' => 11,
    ]);

    $this->actingAs($user)
        ->get(route('arena.match.results', $match))
        ->assertSuccessful()
        ->assertSee('17')
        ->assertSee('11');
});

it('shows the earned xp on the results page', function () {
    $user = User::factory()->create();
    $match = createCompletedResultsMatch($user, [
        'xp_earned' => 350,
    ]);

    $this->actingAs($user)
        ->get(route('arena.match.results', $match))
        ->assertSuccessful()
        ->assertSee('350');
});

it('returns 404 for an in progress match', function () {
    $user = User::factory()->create();
    $match = GameMatch::factory()->create([
        'user_id' => $user->id,
        'match_status_id' => MatchStatus::query()->inProgress()->valueOrFail('id'),
        'match_result_type_id' => null,
        'completed_at' => null,
    ]);

    $this->actingAs($user)
        ->get(route('arena.match.results', $match))
        ->assertNotFound();
});

it('returns 403 for a non owner', function () {
    $match = createCompletedResultsMatch(User::factory()->create());

    $this->actingAs(User::factory()->create())
        ->get(route('arena.match.results', $match))
        ->assertForbidden();
});

it('shows the play again link to the match setup page', function () {
    $user = User::factory()->create();
    $match = createCompletedResultsMatch($user);

    $this->actingAs($user)
        ->get(route('arena.match.results', $match))
        ->assertSuccessful()
        ->assertSee(route('arena.match-setup'), false);
});

it('shows the back to arena link to the dashboard', function () {
    $user = User::factory()->create();
    $match = createCompletedResultsMatch($user);

    $this->actingAs($user)
        ->get(route('arena.match.results', $match))
        ->assertSuccessful()
        ->assertSee(route('arena'), false);
});
