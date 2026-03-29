<?php

use App\Models\PlayerRank;
use App\Models\ScoringRule;
use Database\Seeders\PlayerRankSeeder;
use Database\Seeders\ScoringRuleSeeder;

it('returns the correct rank for each xp threshold', function (int $xp, string $expectedSlug) {
    $this->seed(PlayerRankSeeder::class);

    expect(PlayerRank::forXp($xp)->slug)->toBe($expectedSlug);
})->with([
    [0, 'bronze'],
    [499, 'bronze'],
    [500, 'silver'],
    [1499, 'silver'],
    [1500, 'gold'],
    [3499, 'gold'],
    [3500, 'platinum'],
    [6999, 'platinum'],
    [7000, 'diamond'],
    [9000, 'diamond'],
]);

it('calculates points for every scoring combination', function (int $remainingTokens, int $starCount, int $expectedPoints) {
    $this->seed(ScoringRuleSeeder::class);

    expect(ScoringRule::calculatePoints($remainingTokens, $starCount))->toBe($expectedPoints);
})->with([
    [3, 0, 1],
    [3, 1, 2],
    [3, 2, 3],
    [2, 0, 2],
    [2, 1, 3],
    [2, 2, 5],
    [1, 0, 3],
    [1, 1, 5],
    [1, 2, 8],
    [0, 0, 5],
    [0, 1, 8],
    [0, 2, 12],
]);
