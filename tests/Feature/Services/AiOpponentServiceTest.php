<?php

use App\Models\Card;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchCompartmentCard;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\TokenColor;
use App\Models\User;
use App\Services\AiOpponentService;
use App\Services\CardPurchaseService;
use App\Services\DiceService;
use App\Services\MatchFinalizationService;
use App\Services\MatchInitializationService;
use App\Services\TokenLimitService;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createAiOpponentMatch(): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        User::factory()->create(),
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $aiId = ParticipantType::query()->where('slug', 'ai')->valueOrFail('id');

    $match->update([
        'current_turn_number' => 1,
        'current_participant_type_id' => $aiId,
        'has_acted_this_turn' => false,
    ]);

    return $match->fresh(['difficultyTier', 'matchStatus']);
}

function setAiTokenQuantity(GameMatch $match, string $colorSlug, int $quantity): void
{
    $aiId = ParticipantType::query()->where('slug', 'ai')->valueOrFail('id');
    $tokenColorId = TokenColor::query()->where('slug', $colorSlug)->valueOrFail('id');

    $match->tokenInventories()
        ->where('participant_type_id', $aiId)
        ->where('token_color_id', $tokenColorId)
        ->firstOrFail()
        ->update([
            'quantity' => $quantity,
        ]);
}

function replaceAiFaceUpCard(MatchCompartmentCard $matchCompartmentCard, int $cardNumber): MatchCompartmentCard
{
    $cardId = Card::query()->where('number', $cardNumber)->valueOrFail('id');

    $matchCompartmentCard->update([
        'card_id' => $cardId,
        'is_purchased' => false,
        'purchased_by_participant_type_id' => null,
        'points_scored' => null,
        'purchased_at' => null,
    ]);

    return $matchCompartmentCard->fresh(['card.tokens.tokenColor', 'compartment.cards']);
}

function grantAiCardCost(GameMatch $match, MatchCompartmentCard $matchCompartmentCard): void
{
    foreach ($matchCompartmentCard->card->tokens as $cardToken) {
        $colorSlug = $cardToken->tokenColor->slug;
        setAiTokenQuantity($match, $colorSlug, $cardToken->quantity);
    }
}

function bindAiDeterministicDiceService(string $result): void
{
    app()->instance(DiceService::class, new class($result) extends DiceService
    {
        public function __construct(private readonly string $result) {}

        public function roll(): string
        {
            return $this->result;
        }
    });
}

function firstCardRequiringColor(string $colorSlug): Card
{
    return Card::query()
        ->whereHas('tokens.tokenColor', fn ($query) => $query->where('slug', $colorSlug))
        ->orderBy('number')
        ->firstOrFail();
}

it('executes a dice roll on the ai turn', function () {
    $match = createAiOpponentMatch();

    bindAiDeterministicDiceService('red');

    app(AiOpponentService::class)->executeTurn($match, $match->difficultyTier);

    expect($match->fresh('turns.turnActionType')->turns->where('turnActionType.slug', 'roll_dice')->count())->toBe(1);
});

it('creates a turn record with the ai as the participant type', function () {
    $match = createAiOpponentMatch();

    bindAiDeterministicDiceService('green');

    app(AiOpponentService::class)->executeTurn($match, $match->difficultyTier);

    expect($match->fresh('turns.participantType')->turns->first()->participantType->slug)->toBe('ai');
});

it('adds a token to the ai inventory', function () {
    $match = createAiOpponentMatch();
    $aiId = ParticipantType::query()->where('slug', 'ai')->valueOrFail('id');

    bindAiDeterministicDiceService('blue');

    app(AiOpponentService::class)->executeTurn($match, $match->difficultyTier);

    expect((int) $match->fresh()->tokenInventories()
        ->where('participant_type_id', $aiId)
        ->sum('quantity'))
        ->toBe(1);
});

it('purchases a card when the ai has the required tokens', function () {
    $match = createAiOpponentMatch();
    $faceUpCard = replaceAiFaceUpCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantAiCardCost($match, $faceUpCard);
    bindAiDeterministicDiceService('red');

    app(AiOpponentService::class)->executeTurn($match, $match->difficultyTier);

    expect($faceUpCard->fresh()->is_purchased)->toBeTrue()
        ->and($match->fresh()->ai_cards_purchased)->toBe(1);
});

it('respects the ten token limit', function () {
    $match = createAiOpponentMatch();

    collect($match->compartments()->orderBy('position')->get())
        ->each(function ($compartment): void {
            replaceAiFaceUpCard($compartment->faceUpCard, firstCardRequiringColor('blue')->number);
        });

    collect([
        'red' => 10,
        'green' => 0,
        'white' => 0,
        'yellow' => 0,
        'blue' => 0,
    ])->each(fn (int $quantity, string $colorSlug) => setAiTokenQuantity($match, $colorSlug, $quantity));

    bindAiDeterministicDiceService('red');

    app(AiOpponentService::class)->executeTurn($match, $match->difficultyTier);

    $aiId = ParticipantType::query()->where('slug', 'ai')->valueOrFail('id');

    expect((int) $match->fresh()->tokenInventories()
        ->where('participant_type_id', $aiId)
        ->sum('quantity'))
        ->toBe(10)
        ->and($match->fresh('turns.turnActionType')->turns->where('turnActionType.slug', 'return_tokens')->count())->toBe(1);
});

it('returns the turn to the player after completing the ai action', function () {
    $match = createAiOpponentMatch();

    bindAiDeterministicDiceService('yellow');

    app(AiOpponentService::class)->executeTurn($match, $match->difficultyTier);

    expect($match->fresh('currentParticipantType')->currentParticipantType->slug)->toBe('player')
        ->and($match->fresh()->current_turn_number)->toBe(2)
        ->and($match->fresh()->has_acted_this_turn)->toBeFalse();
});

it('receives the difficulty tier parameter', function () {
    $match = createAiOpponentMatch();
    bindAiDeterministicDiceService('white');

    $service = new class(app(CardPurchaseService::class), app(DiceService::class), app(MatchFinalizationService::class), app(TokenLimitService::class)) extends AiOpponentService
    {
        public ?string $receivedDifficultySlug = null;

        public function executeTurn(GameMatch $match, DifficultyTier $difficultyTier): void
        {
            $this->receivedDifficultySlug = $difficultyTier->slug;

            parent::executeTurn($match, $difficultyTier);
        }
    };

    $service->executeTurn($match, $match->difficultyTier);

    expect($service->receivedDifficultySlug)->toBe($match->difficultyTier->slug);
});

it('handles a free dice result by choosing a random color', function () {
    $match = createAiOpponentMatch();

    bindAiDeterministicDiceService('free');

    app(AiOpponentService::class)->executeTurn($match, $match->difficultyTier);

    $turn = $match->fresh('turns.turnActionType')->turns->first();
    $aiId = ParticipantType::query()->where('slug', 'ai')->valueOrFail('id');

    expect($turn->action_data['dice_result'])->toBe('free')
        ->and($turn->action_data['color_chosen'] ?? null)->toBeIn(['red', 'green', 'white', 'yellow', 'blue'])
        ->and((int) $match->fresh()->tokenInventories()->where('participant_type_id', $aiId)->sum('quantity'))->toBe(1);
});
