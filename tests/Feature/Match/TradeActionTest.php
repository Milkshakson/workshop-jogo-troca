<?php

use App\Livewire\Pages\Arena\MatchBoard;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\QuotationCardTrade;
use App\Models\TokenColor;
use App\Models\User;
use App\Services\MatchInitializationService;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createTradeActionMatch(User $user, string $currentParticipant = 'player', bool $hasActed = false): GameMatch
{
    $match = app(MatchInitializationService::class)->createMatch(
        $user,
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $participantId = ParticipantType::query()->where('slug', $currentParticipant)->valueOrFail('id');

    $match->update([
        'current_participant_type_id' => $participantId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return $match->fresh();
}

function setTradeActionTokenQuantity(GameMatch $match, string $participantSlug, string $colorSlug, int $quantity): void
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

function getTradeActionTokenQuantity(GameMatch $match, string $participantSlug, string $colorSlug): int
{
    $participantId = ParticipantType::query()->where('slug', $participantSlug)->valueOrFail('id');
    $tokenColorId = TokenColor::query()->where('slug', $colorSlug)->valueOrFail('id');

    return (int) $match->fresh()->tokenInventories()
        ->where('participant_type_id', $participantId)
        ->where('token_color_id', $tokenColorId)
        ->valueOrFail('quantity');
}

it('allows the player to execute a valid trade via livewire', function () {
    $user = User::factory()->create();
    $match = createTradeActionMatch($user);
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setTradeActionTokenQuantity($match, 'player', 'red', 1);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('executeTrade', $trade->id, 'left_to_right')
        ->assertSee('Troca concluída');

    expect(getTradeActionTokenQuantity($match, 'player', 'red'))->toBe(0)
        ->and(getTradeActionTokenQuantity($match, 'player', 'white'))->toBe(2)
        ->and($match->fresh()->turns()->count())->toBe(1);
});

it('updates the token inventory in the ui after a trade', function () {
    $user = User::factory()->create();
    $match = createTradeActionMatch($user);
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setTradeActionTokenQuantity($match, 'player', 'red', 1);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('executeTrade', $trade->id, 'left_to_right')
        ->assertSee('Branca')
        ->assertSee('02')
        ->assertSeeHtml('data-token-color="white"')
        ->assertSeeHtml('data-token-quantity="2"');
});

it('disables further actions after a trade is executed', function () {
    $user = User::factory()->create();
    $match = createTradeActionMatch($user);
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setTradeActionTokenQuantity($match, 'player', 'red', 1);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('executeTrade', $trade->id, 'left_to_right')
        ->assertSee('Ação principal já executada.');

    expect($match->fresh()->has_acted_this_turn)->toBeTrue();
});

it('shows an error message when the trade is invalid', function () {
    $user = User::factory()->create();
    $match = createTradeActionMatch($user);
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('executeTrade', $trade->id, 'left_to_right')
        ->assertSee('Você não possui fichas suficientes para executar esta troca.');

    expect($match->fresh()->turns()->count())->toBe(0);
});

it('does not allow the player to trade on the ai turn', function () {
    $user = User::factory()->create();
    $match = createTradeActionMatch($user, currentParticipant: 'ai');
    $trade = QuotationCardTrade::query()->whereRelation('quotationCard', 'number', 1)->orderBy('sort_order')->firstOrFail();

    setTradeActionTokenQuantity($match, 'player', 'red', 1);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('executeTrade', $trade->id, 'left_to_right')
        ->assertSee('Não é a vez deste participante.');

    expect($match->fresh()->turns()->count())->toBe(0)
        ->and($match->fresh()->has_acted_this_turn)->toBeFalse();
});
