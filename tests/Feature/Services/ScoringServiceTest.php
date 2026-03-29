<?php

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\QuotationCard;
use App\Models\User;
use App\Services\MatchInitializationService;
use App\Services\ScoringService;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createScoringServiceMatch(): GameMatch
{
    return app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );
}

it('returns the correct points for all scoring combinations', function (int $remainingTokens, int $starCount, int $expectedPoints) {
    expect(app(ScoringService::class)->calculatePoints($remainingTokens, $starCount, 0))->toBe($expectedPoints);
})->with([
    '3+ tokens 0 stars' => [3, 0, 1],
    '3+ tokens 1 star' => [3, 1, 2],
    '3+ tokens 2 stars' => [3, 2, 3],
    '2 tokens 0 stars' => [2, 0, 2],
    '2 tokens 1 star' => [2, 1, 3],
    '2 tokens 2 stars' => [2, 2, 5],
    '1 token 0 stars' => [1, 0, 3],
    '1 token 1 star' => [1, 1, 5],
    '1 token 2 stars' => [1, 2, 8],
    '0 tokens 0 stars' => [0, 0, 5],
    '0 tokens 1 star' => [0, 1, 8],
    '0 tokens 2 stars' => [0, 2, 12],
]);

it('returns 5 points for 0 remaining tokens with 0 stars', function () {
    expect(app(ScoringService::class)->calculatePoints(0, 0, 0))->toBe(5);
});

it('returns 12 points for 0 remaining tokens with 2 stars', function () {
    expect(app(ScoringService::class)->calculatePoints(0, 2, 0))->toBe(12);
});

it('returns 1 point for 3 or more remaining tokens with 0 stars', function () {
    expect(app(ScoringService::class)->calculatePoints(4, 0, 0))->toBe(1);
});

it('adds the compartment star bonus to the card star count', function () {
    expect(app(ScoringService::class)->calculatePoints(1, 1, 1))->toBe(8);
});

it('caps the effective star count at two', function () {
    expect(app(ScoringService::class)->calculatePoints(0, 2, 2))->toBe(12);
});

it('counts the active star bonuses from emptied compartments', function () {
    $match = createScoringServiceMatch();

    $match->compartments()->whereIn('position', [1, 3])->update([
        'is_star_bonus_active' => true,
    ]);

    expect(app(ScoringService::class)->getActiveStarBonuses($match))->toBe(2);
});
