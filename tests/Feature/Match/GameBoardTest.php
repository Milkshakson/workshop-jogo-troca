<?php

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchResultType;
use App\Models\MatchStatus;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\TurnActionType;
use App\Models\User;
use App\Services\MatchInitializationService;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createGameBoardMatch(User $user, string $currentParticipant = 'player'): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        $user,
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->value('id'),
    );

    $participantTypes = ParticipantType::query()
        ->whereIn('slug', ['player', 'ai'])
        ->get()
        ->keyBy('slug');

    $turnActionTypes = TurnActionType::query()
        ->whereIn('slug', ['roll_dice', 'trade', 'purchase_card', 'return_tokens'])
        ->get()
        ->keyBy('slug');

    $playerInventories = $match->tokenInventories()
        ->where('participant_type_id', $participantTypes->get('player')->id)
        ->with('tokenColor')
        ->get()
        ->keyBy(fn ($inventory) => $inventory->tokenColor->slug);

    collect([
        'red' => 2,
        'green' => 1,
        'white' => 3,
        'yellow' => 1,
        'blue' => 2,
    ])->each(function (int $quantity, string $color) use ($playerInventories): void {
        $playerInventories->get($color)?->update(['quantity' => $quantity]);
    });

    $match->update([
        'current_turn_number' => 4,
        'current_participant_type_id' => $participantTypes->get($currentParticipant)->id,
        'has_acted_this_turn' => false,
        'player_score' => 7,
        'ai_score' => 4,
    ]);

    $match->turns()->createMany([
        [
            'turn_number' => 1,
            'participant_type_id' => $participantTypes->get('player')->id,
            'turn_action_type_id' => $turnActionTypes->get('roll_dice')->id,
            'action_data' => [
                'dice_result' => 'blue',
                'token_color_id' => 5,
            ],
            'created_at' => now()->subMinutes(4),
            'updated_at' => now()->subMinutes(4),
        ],
        [
            'turn_number' => 2,
            'participant_type_id' => $participantTypes->get('ai')->id,
            'turn_action_type_id' => $turnActionTypes->get('roll_dice')->id,
            'action_data' => [
                'dice_result' => 'green',
                'token_color_id' => 2,
            ],
            'created_at' => now()->subMinutes(3),
            'updated_at' => now()->subMinutes(3),
        ],
        [
            'turn_number' => 3,
            'participant_type_id' => $participantTypes->get('player')->id,
            'turn_action_type_id' => $turnActionTypes->get('trade')->id,
            'action_data' => [
                'tokens_given' => ['red' => 1],
                'tokens_received' => ['blue' => 1, 'green' => 1],
            ],
            'created_at' => now()->subMinutes(2),
            'updated_at' => now()->subMinutes(2),
        ],
        [
            'turn_number' => 3,
            'participant_type_id' => $participantTypes->get('player')->id,
            'turn_action_type_id' => $turnActionTypes->get('purchase_card')->id,
            'action_data' => [
                'card_id' => $match->compartments()->firstOrFail()->cards()->firstOrFail()->card_id,
                'points_scored' => 2,
            ],
            'created_at' => now()->subMinute(),
            'updated_at' => now()->subMinute(),
        ],
    ]);

    return $match->fresh([
        'difficultyTier',
        'matchStatus',
        'currentParticipantType',
        'quotationCards.trades.leftItems.tokenColor',
        'quotationCards.trades.rightItems.tokenColor',
        'compartments.cards.card.tokens.tokenColor',
        'compartments.faceUpCard.card.tokens.tokenColor',
        'tokenInventories.participantType',
        'tokenInventories.tokenColor',
        'turns.participantType',
        'turns.turnActionType',
    ]);
}

it('renders the game board page for the match owner', function () {
    $user = User::factory()->create();
    $match = createGameBoardMatch($user);

    $this->actingAs($user)
        ->get('/arena/match/'.$match->id)
        ->assertSuccessful()
        ->assertSee('Resumo da partida')
        ->assertSee('Objetivo atual');
});

it('returns 403 for a non owner trying to access the game board', function () {
    $matchOwner = User::factory()->create();
    $match = createGameBoardMatch($matchOwner);

    $this->actingAs(User::factory()->create())
        ->get('/arena/match/'.$match->id)
        ->assertForbidden();
});

it('displays the player token inventory with the 5 colors', function () {
    $user = User::factory()->create();
    $match = createGameBoardMatch($user);

    $response = $this->actingAs($user)->get('/arena/match/'.$match->id);

    $response->assertSuccessful()
        ->assertSee('Vermelha')
        ->assertSee('Verde')
        ->assertSee('Branca')
        ->assertSee('Amarela')
        ->assertSee('Azul');

    expect(substr_count($response->getContent(), 'data-token-color='))
        ->toBe(5);
});

it('displays the 4 card compartments with face up cards', function () {
    $user = User::factory()->create();
    $match = createGameBoardMatch($user);

    $response = $this->actingAs($user)->get('/arena/match/'.$match->id);

    $response->assertSuccessful()
        ->assertSee('Compartimento 1')
        ->assertSee('Compartimento 2')
        ->assertSee('Compartimento 3')
        ->assertSee('Compartimento 4');

    expect(substr_count($response->getContent(), 'data-testid="compartment-face-up-card"'))
        ->toBe(4);
});

it('displays the 2 active quotation cards', function () {
    $user = User::factory()->create();
    $match = createGameBoardMatch($user);

    $response = $this->actingAs($user)->get('/arena/match/'.$match->id);

    expect(substr_count($response->getContent(), 'data-testid="quotation-card"'))
        ->toBe(2);

    $match->quotationCards
        ->each(fn (QuotationCard $quotationCard) => $response->assertSee($quotationCard->name));
});

it('displays whose turn it is for the player or the ai', function (string $participant, string $expectedLabel) {
    $user = User::factory()->create();
    $match = createGameBoardMatch($user, $participant);

    $this->actingAs($user)
        ->get('/arena/match/'.$match->id)
        ->assertSuccessful()
        ->assertSee($expectedLabel);
})->with([
    'player turn' => ['player', 'É a vez do jogador'],
    'ai turn' => ['ai', 'É a vez da IA'],
]);

it('displays the match summary stats', function () {
    $user = User::factory()->create();
    $match = createGameBoardMatch($user);

    $response = $this->actingAs($user)->get('/arena/match/'.$match->id);

    $response->assertSuccessful()
        ->assertSee('Ações totais')
        ->assertSee('Lançamentos')
        ->assertSee('Trocas');

    expect($response->getContent())->toMatch('/Ações totais.*?04/s')
        ->toMatch('/Lançamentos.*?02/s')
        ->toMatch('/Trocas.*?01/s');
});

it('redirects a completed match to the results page', function () {
    $user = User::factory()->create();
    $match = createGameBoardMatch($user);

    $match->update([
        'match_status_id' => MatchStatus::query()->completed()->value('id'),
        'match_result_type_id' => MatchResultType::query()->value('id'),
        'completed_at' => now(),
    ]);

    $this->actingAs($user)
        ->get('/arena/match/'.$match->id)
        ->assertRedirect('/arena/match/'.$match->id.'/results');
});
