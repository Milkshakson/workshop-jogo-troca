<?php

use App\Models\DifficultyTier;
use App\Models\MatchResultType;
use App\Models\MatchStatus;
use App\Models\ParticipantType;
use App\Models\PlayerRank;
use App\Models\ScoringRule;
use App\Models\TokenColor;
use App\Models\TradeSide;
use App\Models\TurnActionType;
use Database\Seeders\DifficultyTierSeeder;
use Database\Seeders\PlayerRankSeeder;
use Database\Seeders\ScoringRuleSeeder;
use Database\Seeders\TokenColorSeeder;

it('seeds all lookup tables with the correct number of rows', function () {
    $this->seed();

    expect(TokenColor::count())->toBe(5)
        ->and(DifficultyTier::count())->toBe(3)
        ->and(MatchStatus::count())->toBe(4)
        ->and(MatchResultType::count())->toBe(3)
        ->and(TurnActionType::count())->toBe(4)
        ->and(ParticipantType::count())->toBe(2)
        ->and(TradeSide::count())->toBe(2)
        ->and(PlayerRank::count())->toBe(5)
        ->and(ScoringRule::count())->toBe(12);
});

it('seeds token colors with valid hex codes', function () {
    $this->seed(TokenColorSeeder::class);

    expect(TokenColor::count())->toBe(5)
        ->and(TokenColor::query()->whereRaw('hex_code REGEXP ?', ['^#[A-Fa-f0-9]{6}$'])->count())->toBe(5);
});

it('seeds difficulty tiers ordered by sort order', function () {
    $this->seed(DifficultyTierSeeder::class);

    expect(DifficultyTier::query()->orderBy('sort_order')->pluck('slug')->all())
        ->toBe(['padrao-primario', 'cadeia-cruzada', 'mestre-do-caos']);
});

it('seeds scoring rules for all remaining token and star combinations', function () {
    $this->seed(ScoringRuleSeeder::class);

    $combinations = ScoringRule::query()
        ->get()
        ->map(fn (ScoringRule $rule) => sprintf('%s-%s-%s', $rule->min_remaining_tokens, $rule->max_remaining_tokens ?? 'null', $rule->star_count))
        ->all();

    expect($combinations)->toHaveCount(12)
        ->and($combinations)->toMatchArray([
            '3-null-0', '3-null-1', '3-null-2',
            '2-2-0', '2-2-1', '2-2-2',
            '1-1-0', '1-1-1', '1-1-2',
            '0-0-0', '0-0-1', '0-0-2',
        ]);
});

it('seeds player ranks with increasing minimum xp', function () {
    $this->seed(PlayerRankSeeder::class);

    $xpThresholds = PlayerRank::query()->orderBy('sort_order')->pluck('min_xp')->all();

    expect($xpThresholds)->toBe([0, 500, 1500, 3500, 7000]);
});
