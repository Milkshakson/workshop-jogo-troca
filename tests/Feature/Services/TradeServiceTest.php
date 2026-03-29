<?php

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\QuotationCardTrade;
use App\Models\TokenColor;
use App\Models\User;
use App\Services\MatchInitializationService;
use App\Services\TradeService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createTradeServiceMatch(string $currentParticipant = 'player', bool $hasActed = false): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $participantId = ParticipantType::query()->where('slug', $currentParticipant)->valueOrFail('id');

    $match->update([
        'current_participant_type_id' => $participantId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return $match->fresh();
}

function setParticipantTokenQuantity(GameMatch $match, string $participantSlug, string $colorSlug, int $quantity): void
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

function getParticipantTokenQuantity(GameMatch $match, string $participantSlug, string $colorSlug): int
{
    $participantId = ParticipantType::query()->where('slug', $participantSlug)->valueOrFail('id');
    $tokenColorId = TokenColor::query()->where('slug', $colorSlug)->valueOrFail('id');

    return (int) $match->fresh()->tokenInventories()
        ->where('participant_type_id', $participantId)
        ->where('token_color_id', $tokenColorId)
        ->valueOrFail('quantity');
}

it('removes the correct tokens and adds the received tokens on a valid trade', function () {
    $match = createTradeServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setParticipantTokenQuantity($match, 'player', 'red', 1);

    app(TradeService::class)->executeTrade($match, $playerId, $trade->id, 'left_to_right');

    expect(getParticipantTokenQuantity($match, 'player', 'red'))->toBe(0)
        ->and(getParticipantTokenQuantity($match, 'player', 'white'))->toBe(2);
});

it('creates a turn record with the correct trade action data', function () {
    $match = createTradeServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setParticipantTokenQuantity($match, 'player', 'red', 1);

    app(TradeService::class)->executeTrade($match, $playerId, $trade->id, 'left_to_right');

    $turn = $match->fresh('turns.turnActionType')->turns->sole();

    expect($turn->turnActionType->slug)->toBe('trade')
        ->and($turn->action_data)->toMatchArray([
            'quotation_card_trade_id' => $trade->id,
            'direction' => 'left_to_right',
            'tokens_given' => ['red' => 1],
            'tokens_received' => ['white' => 2],
        ]);
});

it('fails with insufficient tokens without applying any inventory changes', function () {
    $match = createTradeServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    expect(fn () => app(TradeService::class)->executeTrade($match, $playerId, $trade->id, 'left_to_right'))
        ->toThrow(ValidationException::class);

    expect(getParticipantTokenQuantity($match, 'player', 'red'))->toBe(0)
        ->and(getParticipantTokenQuantity($match, 'player', 'white'))->toBe(0)
        ->and($match->fresh()->turns()->count())->toBe(0)
        ->and($match->fresh()->has_acted_this_turn)->toBeFalse();
});

it('fails if the participant already acted this turn', function () {
    $match = createTradeServiceMatch(hasActed: true);
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setParticipantTokenQuantity($match, 'player', 'red', 1);

    expect(fn () => app(TradeService::class)->executeTrade($match, $playerId, $trade->id, 'left_to_right'))
        ->toThrow(ValidationException::class);
});

it('fails if it is not the participants turn', function () {
    $match = createTradeServiceMatch(currentParticipant: 'ai');
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setParticipantTokenQuantity($match, 'player', 'red', 1);

    expect(fn () => app(TradeService::class)->executeTrade($match, $playerId, $trade->id, 'left_to_right'))
        ->toThrow(ValidationException::class);
});

it('works in both directions of the quotation card', function () {
    $match = createTradeServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setParticipantTokenQuantity($match, 'player', 'white', 2);

    app(TradeService::class)->executeTrade($match, $playerId, $trade->id, 'right_to_left');

    expect(getParticipantTokenQuantity($match, 'player', 'white'))->toBe(0)
        ->and(getParticipantTokenQuantity($match, 'player', 'red'))->toBe(1);
});

it('fails if the quotation card trade is not active in the match', function () {
    $match = createTradeServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $inactiveTrade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 3)->orderBy('sort_order')->firstOrFail();

    setParticipantTokenQuantity($match, 'player', 'green', 1);

    expect(fn () => app(TradeService::class)->executeTrade($match, $playerId, $inactiveTrade->id, 'left_to_right'))
        ->toThrow(ValidationException::class);
});

it('allows only one trade per turn', function () {
    $match = createTradeServiceMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setParticipantTokenQuantity($match, 'player', 'red', 1);

    app(TradeService::class)->executeTrade($match, $playerId, $trade->id, 'left_to_right');

    expect(fn () => app(TradeService::class)->executeTrade($match->fresh(), $playerId, $trade->id, 'right_to_left'))
        ->toThrow(ValidationException::class);

    expect($match->fresh()->turns()->count())->toBe(1);
});
