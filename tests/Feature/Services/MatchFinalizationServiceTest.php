<?php

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchStatus;
use App\Models\ParticipantType;
use App\Models\User;
use App\Services\MatchFinalizationService;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createMatchForFinalization(array $attributes = []): GameMatch
{
    $user = $attributes['user'] ?? User::factory()->create();

    return GameMatch::factory()->create([
        'user_id' => $user->id,
        'difficulty_tier_id' => $attributes['difficulty_tier_id'] ?? DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
        'match_status_id' => $attributes['match_status_id'] ?? MatchStatus::query()->inProgress()->valueOrFail('id'),
        'current_participant_type_id' => $attributes['current_participant_type_id'] ?? ParticipantType::query()->where('slug', 'player')->valueOrFail('id'),
        'player_score' => $attributes['player_score'] ?? 0,
        'ai_score' => $attributes['ai_score'] ?? 0,
        'player_cards_purchased' => $attributes['player_cards_purchased'] ?? 0,
        'ai_cards_purchased' => $attributes['ai_cards_purchased'] ?? 0,
    ]);
}

it('sets player win when the player score is higher', function () {
    $match = createMatchForFinalization([
        'player_score' => 12,
        'ai_score' => 9,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($match->fresh('matchResultType')->matchResultType->slug)->toBe('player_win');
});

it('sets ai win when the ai score is higher', function () {
    $match = createMatchForFinalization([
        'player_score' => 8,
        'ai_score' => 10,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($match->fresh('matchResultType')->matchResultType->slug)->toBe('ai_win');
});

it('uses fewer purchased cards as the tiebreaker when scores are tied', function () {
    $match = createMatchForFinalization([
        'player_score' => 10,
        'ai_score' => 10,
        'player_cards_purchased' => 2,
        'ai_cards_purchased' => 3,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($match->fresh('matchResultType')->matchResultType->slug)->toBe('player_win');
});

it('sets draw when scores and purchased card counts are tied', function () {
    $match = createMatchForFinalization([
        'player_score' => 10,
        'ai_score' => 10,
        'player_cards_purchased' => 3,
        'ai_cards_purchased' => 3,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($match->fresh('matchResultType')->matchResultType->slug)->toBe('draw');
});

it('calculates xp as base reward plus win bonus for a player win', function () {
    $difficultyTier = DifficultyTier::query()->where('slug', 'cadeia-cruzada')->firstOrFail();
    $match = createMatchForFinalization([
        'difficulty_tier_id' => $difficultyTier->id,
        'player_score' => 14,
        'ai_score' => 11,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($match->fresh()->xp_earned)->toBe($difficultyTier->base_xp_reward + $difficultyTier->win_bonus_xp);
});

it('adds earned xp to the user total xp', function () {
    $user = User::factory()->create([
        'total_xp' => 300,
    ]);
    $difficultyTier = DifficultyTier::query()->where('slug', 'padrao-primario')->firstOrFail();
    $match = createMatchForFinalization([
        'user' => $user,
        'difficulty_tier_id' => $difficultyTier->id,
        'player_score' => 9,
        'ai_score' => 4,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($user->fresh()->total_xp)->toBe(300 + $difficultyTier->base_xp_reward + $difficultyTier->win_bonus_xp);
});

it('updates the user rank when a threshold is crossed', function () {
    $user = User::factory()->create([
        'total_xp' => 450,
    ]);
    $difficultyTier = DifficultyTier::query()->where('slug', 'padrao-primario')->firstOrFail();
    $match = createMatchForFinalization([
        'user' => $user,
        'difficulty_tier_id' => $difficultyTier->id,
        'player_score' => 12,
        'ai_score' => 8,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($user->fresh('playerRank')->playerRank->slug)->toBe('silver');
});

it('sets the match status to completed', function () {
    $match = createMatchForFinalization([
        'player_score' => 7,
        'ai_score' => 5,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($match->fresh('matchStatus')->matchStatus->slug)->toBe('completed');
});

it('sets the completed at timestamp', function () {
    $match = createMatchForFinalization([
        'player_score' => 7,
        'ai_score' => 5,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($match->fresh()->completed_at)->not->toBeNull();
});

it('awards only base xp when the player loses', function () {
    $difficultyTier = DifficultyTier::query()->where('slug', 'mestre-do-caos')->firstOrFail();
    $match = createMatchForFinalization([
        'difficulty_tier_id' => $difficultyTier->id,
        'player_score' => 6,
        'ai_score' => 11,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($match);

    expect($match->fresh()->xp_earned)->toBe($difficultyTier->base_xp_reward)
        ->and($match->fresh('matchResultType')->matchResultType->slug)->toBe('ai_win');
});
