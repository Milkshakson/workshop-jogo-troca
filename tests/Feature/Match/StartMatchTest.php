<?php

use App\Livewire\Pages\Arena\MatchSetup;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchStatus;
use App\Models\QuotationCard;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('creates a match and redirects to the game board when clicking start match', function () {
    $user = User::factory()->create();
    $quotationCards = QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all();
    $difficultyTier = DifficultyTier::query()->orderBy('sort_order')->firstOrFail();

    $component = Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->set('selectedQuotationCardIds', $quotationCards)
        ->set('selectedDifficultyTierId', $difficultyTier->id)
        ->call('startMatch');

    $match = GameMatch::query()->sole();

    $component->assertRedirect(url('/arena/match/'.$match->id));

    expect($match->matchStatus->slug)->toBe('in_progress');
});

it('does not allow the player to start a new match while another one is in progress', function () {
    $user = User::factory()->create();
    $difficultyTier = DifficultyTier::query()->findOrFail(1);
    $existingMatch = GameMatch::factory()->create([
        'user_id' => $user->id,
        'difficulty_tier_id' => $difficultyTier->id,
        'match_status_id' => MatchStatus::query()->firstWhere('slug', 'in_progress')->id,
    ]);

    $quotationCards = QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->set('selectedQuotationCardIds', $quotationCards)
        ->set('selectedDifficultyTierId', $difficultyTier->id)
        ->call('startMatch')
        ->assertRedirect(url('/arena/match/'.$existingMatch->id));

    expect(GameMatch::query()->count())->toBe(1);
});

it('redirects the player to the existing match if one is already in progress', function () {
    $user = User::factory()->create();
    $difficultyTier = DifficultyTier::query()->findOrFail(1);
    $existingMatch = GameMatch::factory()->create([
        'user_id' => $user->id,
        'difficulty_tier_id' => $difficultyTier->id,
        'match_status_id' => MatchStatus::query()->firstWhere('slug', 'in_progress')->id,
    ]);

    $quotationCards = QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->set('selectedQuotationCardIds', $quotationCards)
        ->set('selectedDifficultyTierId', $difficultyTier->id)
        ->call('startMatch')
        ->assertRedirect(url('/arena/match/'.$existingMatch->id));
});
