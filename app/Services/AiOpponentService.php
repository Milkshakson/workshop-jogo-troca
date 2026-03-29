<?php

namespace App\Services;

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchCompartmentCard;
use App\Models\ParticipantType;
use App\Models\TokenColor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AiOpponentService
{
    public function __construct(
        private readonly CardPurchaseService $cardPurchaseService,
        private readonly DiceService $diceService,
        private readonly MatchFinalizationService $matchFinalizationService,
        private readonly TokenLimitService $tokenLimitService,
    ) {}

    public function executeTurn(GameMatch $match, DifficultyTier $difficultyTier): void
    {
        $fullMatch = $this->loadMatchState($match);

        $this->ensureCanAct($fullMatch, $difficultyTier);

        $aiParticipantId = ParticipantType::query()->where('slug', 'ai')->valueOrFail('id');
        $rolledResult = $this->diceService->roll();
        $colorSlug = $rolledResult === 'free'
            ? $this->pickRandomTokenColorSlug()
            : $rolledResult;

        $this->diceService->applyRoll($fullMatch, $aiParticipantId, $colorSlug);

        if ($rolledResult === 'free') {
            $this->syncFreeRollActionData($fullMatch, $colorSlug);
        }

        $fullMatch = $this->loadMatchState($match);

        if ($cardToPurchase = $this->findPurchasableCard($fullMatch, $aiParticipantId)) {
            $this->cardPurchaseService->purchaseCard($fullMatch, $aiParticipantId, $cardToPurchase->id);
            $fullMatch = $this->loadMatchState($match);
        }

        if ($fullMatch->matchStatus->slug === 'completed' || $fullMatch->compartments_emptied >= 2) {
            $this->matchFinalizationService->finalizeMatch($fullMatch);

            return;
        }

        if ($this->tokenLimitService->isOverLimit($fullMatch, $aiParticipantId)) {
            $this->tokenLimitService->returnTokens(
                $fullMatch,
                $aiParticipantId,
                $this->determineRandomTokensToReturn($fullMatch, $aiParticipantId)
            );
            $fullMatch = $this->loadMatchState($match);
        }

        $this->passTurnBackToPlayer($fullMatch);
    }

    protected function loadMatchState(GameMatch $match): GameMatch
    {
        return GameMatch::query()
            ->with([
                'currentParticipantType',
                'difficultyTier',
                'matchStatus',
                'compartments.faceUpCard.card.tokens',
                'tokenInventories.tokenColor',
            ])
            ->findOrFail($match->id);
    }

    protected function findPurchasableCard(GameMatch $match, int $participantTypeId): ?MatchCompartmentCard
    {
        $inventories = $match->tokenInventories
            ->where('participant_type_id', $participantTypeId)
            ->keyBy('token_color_id');

        return $match->compartments
            ->sortBy('position')
            ->map(fn ($compartment) => $compartment->faceUpCard)
            ->filter()
            ->first(function (MatchCompartmentCard $matchCompartmentCard) use ($inventories): bool {
                return $matchCompartmentCard->card->tokens->every(function ($cardToken) use ($inventories): bool {
                    return (int) ($inventories->get($cardToken->token_color_id)?->quantity ?? 0) >= $cardToken->quantity;
                });
            });
    }

    /**
     * @return array<string, int>
     */
    protected function determineRandomTokensToReturn(GameMatch $match, int $participantTypeId): array
    {
        $excessCount = $this->tokenLimitService->getExcessCount($match, $participantTypeId);
        $inventories = $match->tokenInventories
            ->where('participant_type_id', $participantTypeId)
            ->filter(fn ($inventory) => $inventory->quantity > 0)
            ->values();

        $tokensToReturn = [];

        for ($index = 0; $index < $excessCount; $index++) {
            $availableInventories = $inventories->filter(function ($inventory) use ($tokensToReturn): bool {
                $alreadySelected = $tokensToReturn[$inventory->tokenColor->slug] ?? 0;

                return $inventory->quantity > $alreadySelected;
            })->values();

            $selectedInventory = $availableInventories->random();
            $colorSlug = $selectedInventory->tokenColor->slug;

            $tokensToReturn[$colorSlug] = ($tokensToReturn[$colorSlug] ?? 0) + 1;
        }

        return $tokensToReturn;
    }

    protected function pickRandomTokenColorSlug(): string
    {
        return TokenColor::query()->inRandomOrder()->valueOrFail('slug');
    }

    protected function passTurnBackToPlayer(GameMatch $match): void
    {
        if ($match->matchStatus->slug === 'completed') {
            return;
        }

        $playerParticipantId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

        DB::transaction(function () use ($match, $playerParticipantId): void {
            $match->update([
                'current_participant_type_id' => $playerParticipantId,
                'current_turn_number' => $match->current_turn_number + 1,
                'has_acted_this_turn' => false,
            ]);
        });
    }

    protected function syncFreeRollActionData(GameMatch $match, string $colorSlug): void
    {
        $tokenColorId = TokenColor::query()->where('slug', $colorSlug)->valueOrFail('id');

        $match->turns()
            ->latest('id')
            ->firstOrFail()
            ->update([
                'action_data' => [
                    'dice_result' => 'free',
                    'color_chosen' => $colorSlug,
                    'token_color_id' => $tokenColorId,
                ],
            ]);
    }

    private function ensureCanAct(GameMatch $match, DifficultyTier $difficultyTier): void
    {
        if ($match->matchStatus->slug === 'completed') {
            throw ValidationException::withMessages([
                'match' => 'A partida já foi encerrada.',
            ]);
        }

        if ($match->currentParticipantType?->slug !== 'ai') {
            throw ValidationException::withMessages([
                'participant' => 'Não é a vez da IA.',
            ]);
        }

        if ($match->has_acted_this_turn) {
            throw ValidationException::withMessages([
                'turn' => 'A IA já realizou a ação principal deste turno.',
            ]);
        }

        if (! $match->difficultyTier->is($difficultyTier)) {
            throw ValidationException::withMessages([
                'difficulty_tier' => 'O nível de dificuldade informado é inválido.',
            ]);
        }
    }
}
