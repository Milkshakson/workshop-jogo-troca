<?php

use App\Models\Card;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchCompartmentCard;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\User;
use App\Services\AiOpponentService;
use App\Services\CardPurchaseService;
use App\Services\DiceService;
use App\Services\MatchInitializationService;
use App\Services\TurnService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createGameEndMatch(string $currentParticipant = 'player', bool $hasActed = true): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $participantId = ParticipantType::query()->where('slug', $currentParticipant)->valueOrFail('id');

    $match->update([
        'current_turn_number' => 1,
        'current_participant_type_id' => $participantId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return $match->fresh();
}

function replaceGameEndCard(MatchCompartmentCard $matchCompartmentCard, int $cardNumber): MatchCompartmentCard
{
    $cardId = Card::query()->where('number', $cardNumber)->valueOrFail('id');

    $matchCompartmentCard->update([
        'card_id' => $cardId,
        'is_purchased' => false,
        'purchased_by_participant_type_id' => null,
        'points_scored' => null,
        'purchased_at' => null,
    ]);

    return $matchCompartmentCard->fresh(['card.tokens.tokenColor']);
}

function grantGameEndCardCost(GameMatch $match, MatchCompartmentCard $matchCompartmentCard, string $participantSlug = 'player'): void
{
    $participantId = ParticipantType::query()->where('slug', $participantSlug)->valueOrFail('id');

    foreach ($matchCompartmentCard->card->tokens as $cardToken) {
        $match->tokenInventories()
            ->where('participant_type_id', $participantId)
            ->where('token_color_id', $cardToken->token_color_id)
            ->firstOrFail()
            ->update([
                'quantity' => $cardToken->quantity,
            ]);
    }
}

it('does not end the game when only one compartment has been emptied', function () {
    $match = createGameEndMatch();

    $match->update([
        'compartments_emptied' => 1,
    ]);

    app()->instance(AiOpponentService::class, new class extends AiOpponentService
    {
        public function __construct() {}

        public function executeTurn(GameMatch $match, DifficultyTier $difficultyTier): void {}
    });

    app(TurnService::class)->endTurn($match);

    expect($match->fresh('matchStatus')->matchStatus->slug)->toBe('in_progress');
});

it('ends the game when the second compartment becomes empty', function () {
    $match = createGameEndMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $compartment = $match->compartments()->orderBy('position')->firstOrFail();

    $match->update([
        'compartments_emptied' => 1,
    ]);

    $compartment->cards()->where('position', '!=', 1)->update(['is_purchased' => true]);
    $faceUpCard = replaceGameEndCard($compartment->faceUpCard, 1);
    grantGameEndCardCost($match, $faceUpCard);

    app(CardPurchaseService::class)->purchaseCard($match->fresh(), $playerId, $faceUpCard->id);

    expect($match->fresh('matchStatus')->matchStatus->slug)->toBe('completed')
        ->and($match->fresh()->compartments_emptied)->toBe(2);
});

it('does not allow further turns after the game ends', function () {
    $match = createGameEndMatch();

    $match->update([
        'compartments_emptied' => 2,
    ]);

    app(TurnService::class)->endTurn($match);

    $completedMatch = $match->fresh();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    expect(fn () => app(DiceService::class)->applyRoll($completedMatch, $playerId, 'red'))
        ->toThrow(ValidationException::class);
});

it('changes the match status to completed on game end', function () {
    $match = createGameEndMatch();

    $match->update([
        'compartments_emptied' => 2,
    ]);

    app(TurnService::class)->endTurn($match);

    expect($match->fresh('matchStatus')->matchStatus->slug)->toBe('completed')
        ->and($match->fresh()->completed_at)->not->toBeNull();
});

it('triggers game end regardless of whose turn it is', function () {
    $match = createGameEndMatch(currentParticipant: 'ai');

    $match->update([
        'compartments_emptied' => 2,
    ]);

    app(TurnService::class)->endTurn($match);

    expect($match->fresh('matchStatus')->matchStatus->slug)->toBe('completed');
});
