<?php

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\TokenColor;
use App\Models\User;
use App\Services\AiOpponentService;
use App\Services\MatchInitializationService;
use App\Services\TurnService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createTurnServiceMatch(string $currentParticipant = 'player', bool $hasActed = true): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $participantId = ParticipantType::query()->where('slug', $currentParticipant)->valueOrFail('id');

    $match->update([
        'current_turn_number' => 1,
        'current_participant_type_id' => $participantId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return $match->fresh(['difficultyTier', 'matchStatus']);
}

function setTurnServiceTokenQuantity(GameMatch $match, string $participantSlug, string $colorSlug, int $quantity): void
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

it('switches the participant from player to ai when ending the turn', function () {
    $match = createTurnServiceMatch();
    $fakeAiService = new class extends AiOpponentService
    {
        public bool $called = false;

        public function __construct() {}

        public function executeTurn(GameMatch $match, DifficultyTier $difficultyTier): void
        {
            $this->called = true;
        }
    };

    app()->instance(AiOpponentService::class, $fakeAiService);

    app(TurnService::class)->endTurn($match);

    expect($match->fresh('currentParticipantType')->currentParticipantType->slug)->toBe('ai')
        ->and($fakeAiService->called)->toBeTrue();
});

it('switches the participant from ai to player when ending the turn', function () {
    $match = createTurnServiceMatch(currentParticipant: 'ai');

    app(TurnService::class)->endTurn($match);

    expect($match->fresh('currentParticipantType')->currentParticipantType->slug)->toBe('player');
});

it('increments the turn number when ending the turn', function () {
    $match = createTurnServiceMatch();
    app()->instance(AiOpponentService::class, new class extends AiOpponentService
    {
        public function __construct() {}

        public function executeTurn(GameMatch $match, DifficultyTier $difficultyTier): void {}
    });

    app(TurnService::class)->endTurn($match);

    expect($match->fresh()->current_turn_number)->toBe(2);
});

it('resets has acted this turn to false when ending the turn', function () {
    $match = createTurnServiceMatch();
    app()->instance(AiOpponentService::class, new class extends AiOpponentService
    {
        public function __construct() {}

        public function executeTurn(GameMatch $match, DifficultyTier $difficultyTier): void {}
    });

    app(TurnService::class)->endTurn($match);

    expect($match->fresh()->has_acted_this_turn)->toBeFalse();
});

it('fails if the participant has not acted yet', function () {
    $match = createTurnServiceMatch(hasActed: false);

    expect(fn () => app(TurnService::class)->endTurn($match))
        ->toThrow(ValidationException::class);

    expect($match->fresh()->current_turn_number)->toBe(1);
});

it('fails if the participant is over the token limit', function () {
    $match = createTurnServiceMatch();

    collect([
        'red' => 4,
        'green' => 3,
        'white' => 2,
        'yellow' => 2,
    ])->each(fn (int $quantity, string $colorSlug) => setTurnServiceTokenQuantity($match, 'player', $colorSlug, $quantity));

    expect(fn () => app(TurnService::class)->endTurn($match))
        ->toThrow(ValidationException::class);

    expect($match->fresh('currentParticipantType')->currentParticipantType->slug)->toBe('player');
});

it('triggers game end when two compartments have already been emptied', function () {
    $match = createTurnServiceMatch();

    $match->update([
        'compartments_emptied' => 2,
    ]);

    app(TurnService::class)->endTurn($match);

    expect($match->fresh('matchStatus')->matchStatus->slug)->toBe('completed')
        ->and($match->fresh()->completed_at)->not->toBeNull();
});

it('triggers the ai stub when the turn passes to ai', function () {
    $match = createTurnServiceMatch();
    $fakeAiService = new class extends AiOpponentService
    {
        public bool $called = false;

        public ?int $receivedDifficultyTierId = null;

        public function __construct() {}

        public function executeTurn(GameMatch $match, DifficultyTier $difficultyTier): void
        {
            $this->called = true;
            $this->receivedDifficultyTierId = $difficultyTier->id;
        }
    };

    app()->instance(AiOpponentService::class, $fakeAiService);

    app(TurnService::class)->endTurn($match);

    expect($fakeAiService->called)->toBeTrue()
        ->and($fakeAiService->receivedDifficultyTierId)->toBe($match->difficulty_tier_id);
});
