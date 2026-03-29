<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\QuotationCardTrade;
use App\Models\TurnActionType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TradeService
{
    public function executeTrade(
        GameMatch $match,
        int $participantTypeId,
        int $quotationCardTradeId,
        string $direction,
    ): void {
        $this->ensureCanTrade($match, $participantTypeId);

        $trade = QuotationCardTrade::query()
            ->with([
                'quotationCard',
                'leftItems.tokenColor',
                'rightItems.tokenColor',
            ])
            ->find($quotationCardTradeId);

        if (! $trade || ! $match->quotationCards()->where('quotation_cards.id', $trade->quotation_card_id)->exists()) {
            throw ValidationException::withMessages([
                'trade' => 'A cotação selecionada não está ativa nesta partida.',
            ]);
        }

        [$itemsToGive, $itemsToReceive] = match ($direction) {
            'left_to_right' => [$trade->leftItems, $trade->rightItems],
            'right_to_left' => [$trade->rightItems, $trade->leftItems],
            default => throw ValidationException::withMessages([
                'direction' => 'A direção da troca é inválida.',
            ]),
        };

        $inventories = $match->tokenInventories()
            ->where('participant_type_id', $participantTypeId)
            ->get()
            ->keyBy('token_color_id');

        $itemsToGive->each(function ($item) use ($inventories): void {
            $availableQuantity = (int) ($inventories->get($item->token_color_id)?->quantity ?? 0);

            if ($availableQuantity < $item->quantity) {
                throw ValidationException::withMessages([
                    'trade' => 'Você não possui fichas suficientes para executar esta troca.',
                ]);
            }
        });

        $tradeActionTypeId = TurnActionType::query()->where('slug', 'trade')->valueOrFail('id');

        DB::transaction(function () use (
            $direction,
            $inventories,
            $itemsToGive,
            $itemsToReceive,
            $match,
            $participantTypeId,
            $quotationCardTradeId,
            $tradeActionTypeId,
        ): void {
            $itemsToGive->each(function ($item) use ($inventories): void {
                $inventories->get($item->token_color_id)?->decrement('quantity', $item->quantity);
            });

            $itemsToReceive->each(function ($item) use ($inventories): void {
                $inventories->get($item->token_color_id)?->increment('quantity', $item->quantity);
            });

            $match->turns()->create([
                'turn_number' => $match->current_turn_number,
                'participant_type_id' => $participantTypeId,
                'turn_action_type_id' => $tradeActionTypeId,
                'action_data' => [
                    'quotation_card_trade_id' => $quotationCardTradeId,
                    'direction' => $direction,
                    'tokens_given' => $this->formatTradeItems($itemsToGive),
                    'tokens_received' => $this->formatTradeItems($itemsToReceive),
                ],
            ]);

            $match->update([
                'has_acted_this_turn' => true,
            ]);
        });
    }

    private function ensureCanTrade(GameMatch $match, int $participantTypeId): void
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

        if ($match->has_acted_this_turn) {
            throw ValidationException::withMessages([
                'turn' => 'Este participante já realizou a ação principal deste turno.',
            ]);
        }
    }

    /**
     * @param  Collection<int, mixed>  $items
     * @return array<string, int>
     */
    private function formatTradeItems(Collection $items): array
    {
        return $items
            ->mapWithKeys(fn ($item) => [$item->tokenColor->slug => $item->quantity])
            ->all();
    }
}
