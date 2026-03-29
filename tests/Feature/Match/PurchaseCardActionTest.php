<?php

use App\Livewire\Pages\Arena\MatchBoard;
use App\Models\Card;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchCompartmentCard;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\User;
use App\Services\MatchInitializationService;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createPurchaseActionMatch(bool $hasActed = true): array
{
    $user = User::factory()->create();
    $match = app(MatchInitializationService::class)->createMatch(
        $user,
        quotationCardIds: QuotationCard::query()->orderBy('number')->take(2)->pluck('id')->all(),
        difficultyTierId: DifficultyTier::query()->orderBy('sort_order')->valueOrFail('id'),
    );

    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    $match->update([
        'current_participant_type_id' => $playerId,
        'has_acted_this_turn' => $hasActed,
    ]);

    return [$user, $match->fresh()];
}

function setPurchaseActionCard(MatchCompartmentCard $matchCompartmentCard, int $cardNumber): MatchCompartmentCard
{
    $cardId = Card::query()->where('number', $cardNumber)->valueOrFail('id');

    $matchCompartmentCard->update([
        'card_id' => $cardId,
        'is_purchased' => false,
        'purchased_by_participant_type_id' => null,
        'points_scored' => null,
        'purchased_at' => null,
    ]);

    return $matchCompartmentCard->fresh(['card.tokens.tokenColor']);
}

function grantPurchaseActionCardCost(GameMatch $match, MatchCompartmentCard $matchCompartmentCard): void
{
    $playerId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

    foreach ($matchCompartmentCard->card->tokens as $cardToken) {
        $match->tokenInventories()
            ->where('participant_type_id', $playerId)
            ->where('token_color_id', $cardToken->token_color_id)
            ->firstOrFail()
            ->update([
                'quantity' => $cardToken->quantity,
            ]);
    }
}

it('allows the player to purchase an eligible card via livewire', function () {
    [$user, $match] = createPurchaseActionMatch();
    $faceUpCard = setPurchaseActionCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantPurchaseActionCardCost($match, $faceUpCard);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('purchaseCard', $faceUpCard->id)
        ->assertSee('Carta comprada com sucesso.');

    expect($faceUpCard->fresh()->is_purchased)->toBeTrue();
});

it('updates the score display on the board after purchasing a card', function () {
    [$user, $match] = createPurchaseActionMatch();
    $faceUpCard = setPurchaseActionCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantPurchaseActionCardCost($match, $faceUpCard);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('purchaseCard', $faceUpCard->id)
        ->assertSee('Pontuação do jogador')
        ->assertSeeHtml('data-score-value="5"');
});

it('removes the spent tokens from the inventory display after purchase', function () {
    [$user, $match] = createPurchaseActionMatch();
    $faceUpCard = setPurchaseActionCard($match->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    grantPurchaseActionCardCost($match, $faceUpCard);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('purchaseCard', $faceUpCard->id)
        ->assertSeeHtml('data-token-color="red"')
        ->assertSeeHtml('data-token-quantity="0"');
});

it('shows the next card in the compartment after a purchase', function () {
    [$user, $match] = createPurchaseActionMatch();
    $compartment = $match->compartments()->orderBy('position')->firstOrFail();
    $firstCard = setPurchaseActionCard($compartment->faceUpCard, 1);
    setPurchaseActionCard($compartment->cards()->where('position', 2)->firstOrFail(), 2);

    grantPurchaseActionCardCost($match, $firstCard);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $match])
        ->call('purchaseCard', $firstCard->id)
        ->assertSee('Carta #2');
});

it('shows the buy button only when the card is eligible for purchase', function () {
    [$user, $ineligibleMatch] = createPurchaseActionMatch(hasActed: false);
    $ineligibleCard = setPurchaseActionCard($ineligibleMatch->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);

    Livewire::actingAs($user)
        ->test(MatchBoard::class, ['match' => $ineligibleMatch])
        ->assertDontSeeHtml('data-testid="buy-card-'.$ineligibleCard->id.'"');

    [$eligibleUser, $eligibleMatch] = createPurchaseActionMatch();
    $eligibleCard = setPurchaseActionCard($eligibleMatch->compartments()->orderBy('position')->firstOrFail()->faceUpCard, 1);
    grantPurchaseActionCardCost($eligibleMatch, $eligibleCard);

    Livewire::actingAs($eligibleUser)
        ->test(MatchBoard::class, ['match' => $eligibleMatch])
        ->assertSeeHtml('data-testid="buy-card-'.$eligibleCard->id.'"');
});
