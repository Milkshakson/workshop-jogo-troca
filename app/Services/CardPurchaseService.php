<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\MatchCompartmentCard;
use App\Models\TurnActionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CardPurchaseService
{
    public function __construct(
        private readonly MatchFinalizationService $matchFinalizationService,
        private readonly ScoringService $scoringService,
    ) {}

    public function purchaseCard(GameMatch $match, int $participantTypeId, int $matchCompartmentCardId): int
    {
        if ($match->matchStatus()->where('slug', 'completed')->exists()) {
            throw ValidationException::withMessages([
                'match' => 'A partida já foi encerrada.',
            ]);
        }

        if ($match->current_participant_type_id !== $participantTypeId) {
            throw ValidationException::withMessages([
                'participant' => 'Não é a vez deste participante.',
            ]);
        }

        if (! $match->has_acted_this_turn) {
            throw ValidationException::withMessages([
                'turn' => 'Você precisa rolar o dado ou executar uma troca antes de comprar uma carta.',
            ]);
        }

        $matchCompartmentCard = MatchCompartmentCard::query()
            ->with([
                'card.tokens.tokenColor',
                'compartment.cards',
            ])
            ->find($matchCompartmentCardId);

        if (! $matchCompartmentCard || $matchCompartmentCard->compartment->match_id !== $match->id) {
            throw ValidationException::withMessages([
                'card' => 'A carta selecionada não pertence a esta partida.',
            ]);
        }

        $faceUpCardId = $matchCompartmentCard->compartment->cards()
            ->where('is_purchased', false)
            ->orderBy('position')
            ->value('id');

        if ($faceUpCardId !== $matchCompartmentCard->id) {
            throw ValidationException::withMessages([
                'card' => 'Apenas a carta virada para cima pode ser comprada.',
            ]);
        }

        $participantInventories = $match->tokenInventories()
            ->where('participant_type_id', $participantTypeId)
            ->get()
            ->keyBy('token_color_id');

        $matchCompartmentCard->card->tokens->each(function ($cardToken) use ($participantInventories): void {
            $availableQuantity = (int) ($participantInventories->get($cardToken->token_color_id)?->quantity ?? 0);

            if ($availableQuantity < $cardToken->quantity) {
                throw ValidationException::withMessages([
                    'tokens' => 'Você não possui fichas suficientes para comprar esta carta.',
                ]);
            }
        });

        $remainingTokens = $participantInventories->sum('quantity') - $matchCompartmentCard->card->tokens->sum('quantity');
        $activeStarBonuses = $this->scoringService->getActiveStarBonuses($match);
        $pointsScored = $this->scoringService->calculatePoints(
            $remainingTokens,
            $matchCompartmentCard->card->star_count,
            $activeStarBonuses,
        );

        $purchaseActionTypeId = TurnActionType::query()->where('slug', 'purchase_card')->valueOrFail('id');
        $participantSlug = $match->currentParticipantType()->valueOrFail('slug');
        $scoreColumn = $participantSlug === 'player' ? 'player_score' : 'ai_score';
        $cardsPurchasedColumn = $participantSlug === 'player' ? 'player_cards_purchased' : 'ai_cards_purchased';

        DB::transaction(function () use (
            $activeStarBonuses,
            $cardsPurchasedColumn,
            $match,
            $matchCompartmentCard,
            $participantInventories,
            $participantTypeId,
            $pointsScored,
            $purchaseActionTypeId,
            $remainingTokens,
            $scoreColumn,
        ): void {
            $matchCompartmentCard->card->tokens->each(function ($cardToken) use ($participantInventories): void {
                $participantInventories->get($cardToken->token_color_id)?->decrement('quantity', $cardToken->quantity);
            });

            $matchCompartmentCard->update([
                'is_purchased' => true,
                'purchased_by_participant_type_id' => $participantTypeId,
                'points_scored' => $pointsScored,
                'purchased_at' => now(),
            ]);

            $match->incrementEach([
                $scoreColumn => $pointsScored,
                $cardsPurchasedColumn => 1,
            ]);

            $isCompartmentEmpty = ! $matchCompartmentCard->compartment->cards()
                ->where('is_purchased', false)
                ->exists();

            if ($isCompartmentEmpty && ! $matchCompartmentCard->compartment->is_star_bonus_active) {
                $matchCompartmentCard->compartment->update([
                    'is_star_bonus_active' => true,
                ]);

                $match->increment('compartments_emptied');
            }

            $match->turns()->create([
                'turn_number' => $match->current_turn_number,
                'participant_type_id' => $participantTypeId,
                'turn_action_type_id' => $purchaseActionTypeId,
                'action_data' => [
                    'match_compartment_card_id' => $matchCompartmentCard->id,
                    'card_id' => $matchCompartmentCard->card_id,
                    'card_number' => $matchCompartmentCard->card->number,
                    'points_scored' => $pointsScored,
                    'remaining_tokens' => $remainingTokens,
                    'active_star_bonuses' => $activeStarBonuses,
                    'tokens_spent' => $matchCompartmentCard->card->tokens
                        ->mapWithKeys(fn ($cardToken) => [$cardToken->tokenColor->slug => $cardToken->quantity])
                        ->all(),
                ],
            ]);
        });

        $match->refresh();

        if ($match->compartments_emptied >= 2) {
            $this->matchFinalizationService->finalizeMatch($match);
        }

        return $pointsScored;
    }
}
