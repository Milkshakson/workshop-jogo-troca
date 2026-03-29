<?php

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\TokenColor;
use App\Models\User;
use App\Services\MatchInitializationService;
use App\Services\TokenLimitService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createTokenLimitMatch(): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    $match->update([
        'current_participant_type_id' => $playerId,
        'has_acted_this_turn' => true,
    ]);

    return $match->fresh();
}

function setTokenLimitQuantity(GameMatch $match, string $participantSlug, string $colorSlug, int $quantity): void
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

function setupOverLimitInventory(GameMatch $match): int
{
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    collect([
        'red' => 4,
        'green' => 3,
        'white' => 2,
        'yellow' => 2,
        'blue' => 0,
    ])->each(fn (int $quantity, string $colorSlug) => setTokenLimitQuantity($match, 'player', $colorSlug, $quantity));

    return $playerId;
}

it('returns true when the participant is over the token limit', function () {
    $match = createTokenLimitMatch();
    $playerId = setupOverLimitInventory($match);

    expect(app(TokenLimitService::class)->isOverLimit($match, $playerId))->toBeTrue();
});

it('returns false when the participant is within the token limit', function () {
    $match = createTokenLimitMatch();
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    collect([
        'red' => 3,
        'green' => 2,
        'white' => 2,
        'yellow' => 2,
        'blue' => 1,
    ])->each(fn (int $quantity, string $colorSlug) => setTokenLimitQuantity($match, 'player', $colorSlug, $quantity));

    expect(app(TokenLimitService::class)->isOverLimit($match, $playerId))->toBeFalse();
});

it('returns the correct excess token count', function () {
    $match = createTokenLimitMatch();
    $playerId = setupOverLimitInventory($match);

    expect(app(TokenLimitService::class)->getExcessCount($match, $playerId))->toBe(1);
});

it('decreases the correct token inventories when returning tokens', function () {
    $match = createTokenLimitMatch();
    $playerId = setupOverLimitInventory($match);

    app(TokenLimitService::class)->returnTokens($match, $playerId, ['yellow' => 1]);

    $yellowColorId = TokenColor::query()->where('slug', 'yellow')->valueOrFail('id');

    expect((int) $match->fresh()->tokenInventories()
        ->where('participant_type_id', $playerId)
        ->where('token_color_id', $yellowColorId)
        ->valueOrFail('quantity'))
        ->toBe(1);
});

it('fails if the returned amount does not match the excess', function () {
    $match = createTokenLimitMatch();
    $playerId = setupOverLimitInventory($match);

    expect(fn () => app(TokenLimitService::class)->returnTokens($match, $playerId, ['red' => 2]))
        ->toThrow(ValidationException::class);

    expect($match->fresh()->turns()->count())->toBe(0);
});

it('creates a turn record with the correct return token data', function () {
    $match = createTokenLimitMatch();
    $playerId = setupOverLimitInventory($match);

    app(TokenLimitService::class)->returnTokens($match, $playerId, ['yellow' => 1]);

    $turn = $match->fresh('turns.turnActionType')->turns->sole();

    expect($turn->turnActionType->slug)->toBe('return_tokens')
        ->and($turn->action_data)->toBe([
            'tokens_returned' => ['yellow' => 1],
        ]);
});

it('fails if the participant does not have the specified tokens to return', function () {
    $match = createTokenLimitMatch();
    $playerId = setupOverLimitInventory($match);

    expect(fn () => app(TokenLimitService::class)->returnTokens($match, $playerId, ['blue' => 1]))
        ->toThrow(ValidationException::class);

    expect($match->fresh()->turns()->count())->toBe(0);
});
