<?php

use App\Models\Card;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchCompartmentCard;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\TokenColor;
use App\Models\User;
use App\Services\CardPurchaseService;
use App\Services\MatchInitializationService;
use App\Services\ScoringService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createCardPurchaseMatch(bool $hasActed = true): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    $match->update([
        'current_participant_type_id' => $playerId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return $match->fresh();
}

function replaceFaceUpCard(MatchCompartmentCard $matchCompartmentCard, int $cardNumber): MatchCompartmentCard
{
    $cardId = Card::query()->where('number', $cardNumber)->valueOrFail('id');

    $matchCompartmentCard->update([
        'card_id' => $cardId,
        'is_purchased' => false,
        'purchased_by_participant_type_id' => null,
        'points_scored' => null,
        'purchased_at' => null,
    ]);

    return $matchCompartmentCard->fresh(['card.tokens.tokenColor', 'compartment.cards']);
}

function grantCardCostToPlayer(GameMatch $match, MatchCompartmentCard $matchCompartmentCard, int $extraTokens = 0): void
{
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    foreach ($matchCompartmentCard->card->tokens as $cardToken) {
        $match->tokenInventories()
            ->where('participant_type_id', $playerId)
            ->where('token_color_id', $cardToken->token_color_id)
            ->firstOrFail()
            ->update([
                'quantity' => $cardToken->quantity,
            ]);
    }

    if ($extraTokens > 0) {
        $redColorId = TokenColor::query()->where('slug', 'red')->valueOrFail('id');

        $match->tokenInventories()
            ->where('participant_type_id', $playerId)
            ->where('token_color_id', $redColorId)
            ->firstOrFail()
            ->increment('quantity', $extraTokens);
    }
}

function playerTokenTotal(GameMatch $match): int
{
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    return (int) $match->fresh()->tokenInventories()
        ->where('participant_type_id', $playerId)
        ->sum('quantity');
}

it('removes the correct tokens on a successful purchase', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $faceUpCard = replaceFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id);

    expect(playerTokenTotal($match))->toBe(0);
});

it('marks the card as purchased with the correct participant', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $faceUpCard = replaceFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id);

    $purchasedCard = $faceUpCard->fresh();

    expect($purchasedCard->is_purchased)->toBeTrue()
        ->and($purchasedCard->purchased_by_participant_type_id)->toBe($playerId)
        ->and($purchasedCard->purchased_at)->not->toBeNull();
});

it('calculates the points correctly and stores them on the card record', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $faceUpCard = replaceFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    $points = app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id);

    expect($points)->toBe(5)
        ->and($faceUpCard->fresh()->points_scored)->toBe(5);
});

it('updates the match score for the correct participant', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $faceUpCard = replaceFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    $points = app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id);

    expect($match->fresh()->player_score)->toBe($points)
        ->and($match->fresh()->ai_score)->toBe(0);
});

it('increments the purchased cards counter for the correct participant', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $faceUpCard = replaceFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id);

    expect($match->fresh()->player_cards_purchased)->toBe(1)
        ->and($match->fresh()->ai_cards_purchased)->toBe(0);
});

it('fails if the participant has not acted this turn', function () {
    $match = createCardPurchaseMatch(hasActed: false);
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $faceUpCard = replaceFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    expect(fn () => app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id))
        ->toThrow(ValidationException::class);

    expect($faceUpCard->fresh()->is_purchased)->toBeFalse();
});

it('fails if the card is not face up', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $compartment = $match->compartments()->orderBy('position')->firstOrFail();
    $hiddenCard = replaceFaceUpCard($compartment->cards()->where('position', 2)->firstOrFail(), 1);

    grantCardCostToPlayer($match, $hiddenCard);

    expect(fn () => app(CardPurchaseService::class)->purchaseCard($match, $playerId, $hiddenCard->id))
        ->toThrow(ValidationException::class);
});

it('fails if the participant lacks the required tokens', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $faceUpCard = replaceFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    expect(fn () => app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id))
        ->toThrow(ValidationException::class);

    expect($faceUpCard->fresh()->is_purchased)->toBeFalse();
});

it('activates the compartment star bonus when the last card is purchased', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $compartment = $match->compartments()->orderBy('position')->firstOrFail();
    $compartment->cards()->where('position', '!=', 1)->update(['is_purchased' => true]);
    $faceUpCard = replaceFaceUpCard($compartment->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id);

    expect($compartment->fresh()->is_star_bonus_active)->toBeTrue();
});

it('increments compartments emptied when a compartment becomes empty', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $compartment = $match->compartments()->orderBy('position')->firstOrFail();
    $compartment->cards()->where('position', '!=', 1)->update(['is_purchased' => true]);
    $faceUpCard = replaceFaceUpCard($compartment->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id);

    expect($match->fresh()->compartments_emptied)->toBe(1);
});

it('uses the active star bonus on subsequent purchases', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    $firstCompartment = $match->compartments()->orderBy('position')->firstOrFail();
    $firstCompartment->cards()->where('position', '!=', 1)->update(['is_purchased' => true]);
    $firstPurchaseCard = replaceFaceUpCard($firstCompartment->faceUpCard, 1);

    grantCardCostToPlayer($match, $firstPurchaseCard);
    app(CardPurchaseService::class)->purchaseCard($match, $playerId, $firstPurchaseCard->id);

    $match->refresh()->update(['has_acted_this_turn' => true]);

    $secondCompartment = $match->fresh()->compartments()->orderBy('position')->skip(1)->firstOrFail();
    $secondPurchaseCard = replaceFaceUpCard($secondCompartment->faceUpCard, 1);

    grantCardCostToPlayer($match->fresh(), $secondPurchaseCard);

    $points = app(CardPurchaseService::class)->purchaseCard($match->fresh(), $playerId, $secondPurchaseCard->id);
    $expectedPoints = app(ScoringService::class)->calculatePoints(0, 0, 1);

    expect($points)->toBe($expectedPoints);
});

it('creates a turn record with the correct purchase action data', function () {
    $match = createCardPurchaseMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $faceUpCard = replaceFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantCardCostToPlayer($match, $faceUpCard);

    $points = app(CardPurchaseService::class)->purchaseCard($match, $playerId, $faceUpCard->id);
    $turn = $match->fresh('turns.turnActionType')->turns->sole();

    expect($turn->turnActionType->slug)->toBe('purchase_card')
        ->and($turn->action_data)->toMatchArray([
            'match_compartment_card_id' => $faceUpCard->id,
            'card_id' => $faceUpCard->card_id,
            'card_number' => 1,
            'points_scored' => $points,
            'remaining_tokens' => 0,
        ]);
});
