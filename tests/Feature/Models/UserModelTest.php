<?php

use App\Models\GameMatch;
use App\Models\PlayerRank;
use App\Models\User;
use Database\Seeders\PlayerRankSeeder;
use Illuminate\Database\QueryException;

it('creates a user with username email and password', function () {
    $user = User::factory()->create([
        'username' => 'jogador123',
        'email' => 'jogador@example.com',
        'password' => 'password',
    ]);

    expect($user->username)->toBe('jogador123')
        ->and($user->email)->toBe('jogador@example.com')
        ->and($user->password)->not->toBe('password');
});

it('enforces username uniqueness', function () {
    User::factory()->create(['username' => 'duplicado']);

    expect(fn () => User::factory()->create(['username' => 'duplicado']))
        ->toThrow(QueryException::class);
});

it('enforces username length between three and twenty characters', function () {
    expect(fn () => User::factory()->create(['username' => 'ab']))->toThrow(QueryException::class)
        ->and(fn () => User::factory()->create(['username' => str_repeat('a', 21)]))->toThrow(QueryException::class);

    expect(User::factory()->create(['username' => 'abc'])->exists)->toBeTrue()
        ->and(User::factory()->create(['username' => str_repeat('b', 20)])->exists)->toBeTrue();
});

it('returns the correct player rank relationship', function () {
    $this->seed(PlayerRankSeeder::class);

    $rank = PlayerRank::firstWhere('slug', 'gold');
    $user = User::factory()->create(['player_rank_id' => $rank->id]);

    expect($user->playerRank)->not->toBeNull()
        ->and($user->playerRank->is($rank))->toBeTrue();
});

it('returns the associated matches relationship', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $userMatch = GameMatch::factory()->create(['user_id' => $user->id]);
    GameMatch::factory()->create(['user_id' => $otherUser->id]);

    expect($user->matches)->toHaveCount(1)
        ->and($user->matches->first()->is($userMatch))->toBeTrue();
});
