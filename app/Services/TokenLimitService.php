<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\TurnActionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TokenLimitService
{
    public function isOverLimit(GameMatch $match, int $participantTypeId): bool
    {
        return $this->getTotalTokens($match, $participantTypeId) > 10;
    }

    public function getExcessCount(GameMatch $match, int $participantTypeId): int
    {
        return max($this->getTotalTokens($match, $participantTypeId) - 10, 0);
    }

    /**
     * @param  array<string, int>  $tokensToReturn
     */
    public function returnTokens(GameMatch $match, int $participantTypeId, array $tokensToReturn): void
    {
        if ($match->matchStatus()->where('slug', 'completed')->exists()) {
            throw ValidationException::withMessages([
                'match' => 'A partida já foi encerrada.',
            ]);
        }

        $excessCount = $this->getExcessCount($match, $participantTypeId);
        $totalToReturn = array_sum($tokensToReturn);

        if ($totalToReturn !== $excessCount) {
            throw ValidationException::withMessages([
                'tokens' => 'A quantidade devolvida deve corresponder exatamente ao excesso de fichas.',
            ]);
        }

        $inventories = $match->tokenInventories()
            ->where('participant_type_id', $participantTypeId)
            ->with('tokenColor')
            ->get()
            ->keyBy(fn ($inventory) => $inventory->tokenColor->slug);

        foreach ($tokensToReturn as $colorSlug => $quantity) {
            $availableQuantity = (int) ($inventories->get($colorSlug)?->quantity ?? 0);

            if ($quantity < 0 || $availableQuantity < $quantity) {
                throw ValidationException::withMessages([
                    'tokens' => 'Você não possui as fichas selecionadas para devolução.',
                ]);
            }
        }

        $returnTokensActionTypeId = TurnActionType::query()->where('slug', 'return_tokens')->valueOrFail('id');

        DB::transaction(function () use (
            $inventories,
            $match,
            $participantTypeId,
            $returnTokensActionTypeId,
            $tokensToReturn,
        ): void {
            foreach ($tokensToReturn as $colorSlug => $quantity) {
                if ($quantity <= 0) {
                    continue;
                }

                $inventories->get($colorSlug)?->decrement('quantity', $quantity);
            }

            $match->turns()->create([
                'turn_number' => $match->current_turn_number,
                'participant_type_id' => $participantTypeId,
                'turn_action_type_id' => $returnTokensActionTypeId,
                'action_data' => [
                    'tokens_returned' => array_filter($tokensToReturn),
                ],
            ]);
        });
    }

    private function getTotalTokens(GameMatch $match, int $participantTypeId): int
    {
        return (int) $match->tokenInventories()
            ->where('participant_type_id', $participantTypeId)
            ->sum('quantity');
    }
}
