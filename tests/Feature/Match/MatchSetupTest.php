<?php

use App\Livewire\Pages\Arena\MatchSetup;
use App\Models\DifficultyTier;
use App\Models\QuotationCard;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('renders the match setup page for an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/arena/new-match')
        ->assertSuccessful();
});

it('displays all 10 quotation cards', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/arena/new-match');

    expect(QuotationCard::query()->count())->toBe(10);

    QuotationCard::query()
        ->orderBy('number')
        ->each(fn (QuotationCard $quotationCard) => $response->assertSee($quotationCard->name));
});

it('displays all 3 difficulty tiers', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/arena/new-match');

    expect(DifficultyTier::query()->count())->toBe(3);

    DifficultyTier::query()
        ->orderBy('sort_order')
        ->each(fn (DifficultyTier $difficultyTier) => $response->assertSee($difficultyTier->name));
});

it('allows the player to select exactly 2 quotation cards', function () {
    $user = User::factory()->create();
    $quotationCards = QuotationCard::query()->orderBy('number')->take(2)->get();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->call('toggleQuotationCardSelection', $quotationCards[0]->id)
        ->call('toggleQuotationCardSelection', $quotationCards[1]->id)
        ->assertSet('selectedQuotationCardIds', [$quotationCards[0]->id, $quotationCards[1]->id])
        ->assertSee('2/2 Selecionadas');
});

it('deselects the first quotation card when selecting a 3rd card', function () {
    $user = User::factory()->create();
    $quotationCards = QuotationCard::query()->orderBy('number')->take(3)->get();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->call('toggleQuotationCardSelection', $quotationCards[0]->id)
        ->call('toggleQuotationCardSelection', $quotationCards[1]->id)
        ->call('toggleQuotationCardSelection', $quotationCards[2]->id)
        ->assertSet('selectedQuotationCardIds', [$quotationCards[1]->id, $quotationCards[2]->id]);
});

it('allows the player to select 1 difficulty tier', function () {
    $user = User::factory()->create();
    $difficultyTier = DifficultyTier::query()->orderBy('sort_order')->first();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->call('selectDifficultyTier', $difficultyTier->id)
        ->assertSet('selectedDifficultyTierId', $difficultyTier->id);
});

it('keeps start match disabled with 0 quotation cards selected', function () {
    $user = User::factory()->create();
    $difficultyTier = DifficultyTier::query()->orderBy('sort_order')->first();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->call('selectDifficultyTier', $difficultyTier->id)
        ->assertSeeHtml('data-can-start-match="false"');
});

it('keeps start match disabled with 1 quotation card selected', function () {
    $user = User::factory()->create();
    $quotationCard = QuotationCard::query()->orderBy('number')->first();
    $difficultyTier = DifficultyTier::query()->orderBy('sort_order')->first();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->call('toggleQuotationCardSelection', $quotationCard->id)
        ->call('selectDifficultyTier', $difficultyTier->id)
        ->assertSeeHtml('data-can-start-match="false"');
});

it('keeps start match disabled with no difficulty tier selected', function () {
    $user = User::factory()->create();
    $quotationCards = QuotationCard::query()->orderBy('number')->take(2)->get();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->call('toggleQuotationCardSelection', $quotationCards[0]->id)
        ->call('toggleQuotationCardSelection', $quotationCards[1]->id)
        ->assertSeeHtml('data-can-start-match="false"');
});

it('enables start match with 2 quotation cards and 1 tier selected', function () {
    $user = User::factory()->create();
    $quotationCards = QuotationCard::query()->orderBy('number')->take(2)->get();
    $difficultyTier = DifficultyTier::query()->orderBy('sort_order')->first();

    Livewire::actingAs($user)
        ->test(MatchSetup::class)
        ->call('toggleQuotationCardSelection', $quotationCards[0]->id)
        ->call('toggleQuotationCardSelection', $quotationCards[1]->id)
        ->call('selectDifficultyTier', $difficultyTier->id)
        ->assertSeeHtml('data-can-start-match="true"');
});
