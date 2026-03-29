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

function createProgressionMatch(User $user, DifficultyTier $difficultyTier, array $attributes = []): GameMatch
{
    return GameMatch::factory()->create([
        'user_id' => $user->id,
        'difficulty_tier_id' => $difficultyTier->id,
        'match_status_id' => MatchStatus::query()->inProgress()->valueOrFail('id'),
        'current_participant_type_id' => ParticipantType::query()->where('slug', 'player')->valueOrFail('id'),
        'player_score' => $attributes['player_score'] ?? 10,
        'ai_score' => $attributes['ai_score'] ?? 5,
        'player_cards_purchased' => $attributes['player_cards_purchased'] ?? 2,
        'ai_cards_purchased' => $attributes['ai_cards_purchased'] ?? 3,
    ]);
}

it('starts the user at bronze rank with zero xp', function () {
    $user = User::factory()->create();

    expect($user->fresh('playerRank')->total_xp)->toBe(0)
        ->and($user->fresh('playerRank')->playerRank->slug)->toBe('bronze');
});

it('updates the user rank to silver at 500 xp', function () {
    $user = User::factory()->create([
        'total_xp' => 500,
    ]);

    expect($user->fresh('playerRank')->playerRank->slug)->toBe('silver');
});

it('updates the user rank to gold at 1500 xp', function () {
    $user = User::factory()->create([
        'total_xp' => 1500,
    ]);

    expect($user->fresh('playerRank')->playerRank->slug)->toBe('gold');
});

it('updates the user rank to platinum at 3500 xp', function () {
    $user = User::factory()->create([
        'total_xp' => 3500,
    ]);

    expect($user->fresh('playerRank')->playerRank->slug)->toBe('platinum');
});

it('updates the user rank to diamond at 7000 xp', function () {
    $user = User::factory()->create([
        'total_xp' => 7000,
    ]);

    expect($user->fresh('playerRank')->playerRank->slug)->toBe('diamond');
});

it('does not downgrade the rank when total xp decreases', function () {
    $user = User::factory()->create([
        'total_xp' => 7000,
    ]);

    $user->update([
        'total_xp' => 100,
    ]);

    expect($user->fresh('playerRank')->playerRank->slug)->toBe('diamond')
        ->and($user->fresh()->total_xp)->toBe(100);
});

it('accumulates xp correctly across multiple matches', function () {
    $user = User::factory()->create();
    $firstTier = DifficultyTier::query()->where('slug', 'padrao-primario')->firstOrFail();
    $secondTier = DifficultyTier::query()->where('slug', 'cadeia-cruzada')->firstOrFail();

    $firstMatch = createProgressionMatch($user, $firstTier, [
        'player_score' => 10,
        'ai_score' => 8,
    ]);
    $secondMatch = createProgressionMatch($user, $secondTier, [
        'player_score' => 7,
        'ai_score' => 11,
    ]);

    app(MatchFinalizationService::class)->finalizeMatch($firstMatch);
    app(MatchFinalizationService::class)->finalizeMatch($secondMatch);

    $expectedXp = $firstTier->base_xp_reward + $firstTier->win_bonus_xp + $secondTier->base_xp_reward;

    expect($user->fresh('playerRank')->total_xp)->toBe($expectedXp)
        ->and($user->fresh('playerRank')->playerRank->slug)->toBe('bronze');
});
