<?php

use App\Models\Card;
use App\Models\DifficultyTier;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\User;
use App\Services\MatchInitializationService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function selectedQuotationCardIds(): array
{
    return QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all();
}

function selectedDifficultyTierId(): int
{
    return DifficultyTier::query()->orderBy('sort_order')->value('id');
}

it('creates a match with in progress status', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->matchStatus->slug)->toBe('in_progress');
});

it('attaches exactly 2 quotation cards to the match', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->quotationCards)->toHaveCount(2);
});

it('creates exactly 4 compartments', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->compartments)->toHaveCount(4);
});

it('creates exactly 5 cards in each compartment', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->compartments->every(fn ($compartment) => $compartment->cards->count() === 5))->toBeTrue();
});

it('distributes 20 unique cards without duplicates', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    $cardIds = $match->compartments
        ->flatMap(fn ($compartment) => $compartment->cards->pluck('card_id'))
        ->values();

    expect($cardIds)->toHaveCount(20)
        ->and($cardIds->unique())->toHaveCount(20)
        ->and(Card::query()->count())->toBe(45);
});

it('assigns card positions from 1 to 5 within each compartment', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->compartments->every(function ($compartment): bool {
        return $compartment->cards
            ->sortBy('position')
            ->pluck('position')
            ->values()
            ->all() === [1, 2, 3, 4, 5];
    }))->toBeTrue();
});

it('creates 10 token inventory rows for the 2 participants and 5 colors', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->tokenInventories)->toHaveCount(10);
});

it('starts all token inventories with quantity 0', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->tokenInventories->every(fn ($inventory) => $inventory->quantity === 0))->toBeTrue();
});

it('randomly assigns the first turn to either the player or the ai', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->currentParticipantType->slug)->toBeIn(['player', 'ai'])
        ->and(ParticipantType::query()->where('slug', $match->currentParticipantType->slug)->exists())->toBeTrue();
});

it('sets started at when initializing the match', function () {
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->started_at)->not->toBeNull();
});

it('associates the match with the correct user', function () {
    $user = User::factory()->create();

    $match = app(MatchInitializationService::class)->createMatch(
        $user,
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: selectedDifficultyTierId(),
    );

    expect($match->user->is($user))->toBeTrue();
});

it('associates the match with the correct difficulty tier', function () {
    $difficultyTier = DifficultyTier::query()->orderByDesc('sort_order')->firstOrFail();

    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: $difficultyTier->id,
    );

    expect($match->difficultyTier->is($difficultyTier))->toBeTrue();
});

it('rejects fewer or more than 2 quotation card ids', function (callable $quotationCardIdsResolver) {
    expect(fn () => app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: $quotationCardIdsResolver(),
        difficultyTierId: selectedDifficultyTierId(),
    ))->toThrow(ValidationException::class);
})->with([
    'fewer than two' => [fn (): array => [selectedQuotationCardIds()[0]]],
    'more than two' => [fn (): array => [...selectedQuotationCardIds(), QuotationCard::query()->orderByDesc('number')->value('id')]],
]);

it('rejects an invalid difficulty tier id', function () {
    expect(fn () => app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: selectedQuotationCardIds(),
        difficultyTierId: 999,
    ))->toThrow(ValidationException::class);
});
