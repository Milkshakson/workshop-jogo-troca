<?php

use App\Livewire\Pages\Arena\MatchBoard;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\TokenColor;
use App\Models\User;
use App\Services\AiOpponentService;
use App\Services\DiceService;
use App\Services\MatchInitializationService;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createEndTurnMatch(bool $hasActed = true): array
{
    $user = User::factory()->create();
    $match = app(MatchInitializationService::class)->createMatch(
        $user,
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    $match->update([
        'current_turn_number' => 1,
        'current_participant_type_id' => $playerId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return [$user, $match->fresh()];
}

function setEndTurnTokenQuantity(GameMatch $match, string $participantSlug, string $colorSlug, int $quantity): void
{
    $participantId = ParticipantType::query()->where('slug', $participantSlug)->valueOrFail('id');
    $tokenColorId = TokenColor::query()->where('slug', $colorSlug)->valueOrFail('id');

    $match->tokenInventories()
        ->where('participant_type_id', $participantId)
        ->where('token_color_id', $tokenColorId)
        ->firstOrFail()
        ->update([
            'quantity' => $quantity,
        ]);
}

it('allows the player to end the turn after acting via livewire', function () {
    [$user, $match] = createEndTurnMatch();

    app()->instance(AiOpponentService::class, new class extends AiOpponentService
    {
        public function __construct() {}

        public function executeTurn(GameMatch $match, DifficultyTier $difficultyTier): void {}
    });

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('endTurn')
        ->assertSee('É a vez da IA')
        ->assertDontSeeHtml('data-testid="end-turn-button"');

    expect($match->fresh('currentParticipantType')->currentParticipantType->slug)->toBe('ai')
        ->and($match->fresh()->current_turn_number)->toBe(2)
        ->and($match->fresh()->has_acted_this_turn)->toBeFalse();
});

it('hides the end turn button before the player acts', function () {
    [$user, $match] = createEndTurnMatch(hasActed: false);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->assertDontSeeHtml('data-testid="end-turn-button"');
});

it('hides the end turn button when the player is over the token limit', function () {
    [$user, $match] = createEndTurnMatch();

    collect([
        'red' => 4,
        'green' => 3,
        'white' => 2,
        'yellow' => 2,
    ])->each(fn (int $quantity, string $colorSlug) => setEndTurnTokenQuantity($match, 'player', $colorSlug, $quantity));

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match->fresh()])
        ->assertDontSeeHtml('data-testid="end-turn-button"')
        ->assertSee('Você precisa devolver as fichas excedentes antes de encerrar o turno.');
});

it('transitions to the ai turn and back to the player', function () {
    [$user, $match] = createEndTurnMatch();

    app()->instance(DiceService::class, new class extends DiceService
    {
        public function roll(): string
        {
            return 'red';
        }
    });

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('endTurn')
        ->assertSee('É a vez do jogador')
        ->assertDontSeeHtml('data-testid="end-turn-button"');

    expect($match->fresh('currentParticipantType')->currentParticipantType->slug)->toBe('player')
        ->and($match->fresh()->current_turn_number)->toBe(3)
        ->and($match->fresh()->turns()->count())->toBe(1);
});

it('redirects to the results page when the game end condition is met', function () {
    [$user, $match] = createEndTurnMatch();

    $match->update([
        'compartments_emptied' => 2,
    ]);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match->fresh()])
        ->call('endTurn')
        ->assertRedirect(route('arena.match.results', $match));

    expect($match->fresh('matchStatus')->matchStatus->slug)->toBe('completed');
});
