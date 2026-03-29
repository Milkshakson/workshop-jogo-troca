<?php

namespace App\Services;

use App\Models\Card;
use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\MatchStatus;
use App\Models\ParticipantType;
use App\Models\QuotationCard;
use App\Models\TokenColor;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MatchInitializationService
{
    /**
     * @param  array<int>  $quotationCardIds
     */
    public function createMatch(User $user, array $quotationCardIds, int $difficultyTierId): GameMatch
    {
        $quotationCardIds = array_values(array_unique(array_map('intval', $quotationCardIds)));

        if (count($quotationCardIds) !== 2) {
            throw ValidationException::withMessages([
                'quotation_card_ids' => 'Você deve selecionar exatamente 2 cartas de cotação.',
            ]);
        }

        $difficultyTier = DifficultyTier::query()->find($difficultyTierId);

        if (! $difficultyTier) {
            throw ValidationException::withMessages([
                'difficulty_tier_id' => 'O nível de dificuldade selecionado não existe.',
            ]);
        }

        $quotationCardsCount = QuotationCard::query()
            ->whereIn('id', $quotationCardIds)
            ->count();

        if ($quotationCardsCount !== 2) {
            throw ValidationException::withMessages([
                'quotation_card_ids' => 'As cartas de cotação selecionadas são inválidas.',
            ]);
        }

        $statuses = MatchStatus::query()
            ->whereIn('slug', ['pending', 'in_progress'])
            ->get()
            ->keyBy('slug');

        $participants = ParticipantType::query()
            ->whereIn('slug', ['player', 'ai'])
            ->get()
            ->keyBy('slug');

        $tokenColors = TokenColor::query()
            ->orderBy('id')
            ->get();

        $selectedCards = Card::query()
            ->inRandomOrder()
            ->limit(20)
            ->get(['id'])
            ->shuffle()
            ->values();

        return DB::transaction(function () use (
            $difficultyTier,
            $participants,
            $quotationCardIds,
            $selectedCards,
            $statuses,
            $tokenColors,
            $user,
        ): GameMatch {
            $match = GameMatch::create([
                'user_id' => $user->id,
                'difficulty_tier_id' => $difficultyTier->id,
                'match_status_id' => $statuses->get('pending')->id,
            ]);

            $match->quotationCards()->attach($quotationCardIds);

            foreach ($selectedCards->chunk(5) as $compartmentOffset => $cardsChunk) {
                $compartment = $match->compartments()->create([
                    'position' => $compartmentOffset + 1,
                    'is_star_bonus_active' => false,
                ]);

                foreach ($cardsChunk->values() as $cardOffset => $card) {
                    $compartment->cards()->create([
                        'card_id' => $card->id,
                        'position' => $cardOffset + 1,
                        'is_purchased' => false,
                    ]);
                }
            }

            foreach ($participants as $participant) {
                foreach ($tokenColors as $tokenColor) {
                    $match->tokenInventories()->create([
                        'participant_type_id' => $participant->id,
                        'token_color_id' => $tokenColor->id,
                        'quantity' => 0,
                    ]);
                }
            }

            $firstParticipant = $participants->random();

            $match->update([
                'match_status_id' => $statuses->get('in_progress')->id,
                'current_turn_number' => 1,
                'current_participant_type_id' => $firstParticipant->id,
                'has_acted_this_turn' => false,
                'started_at' => now(),
            ]);

            return $match->fresh([
                'user',
                'difficultyTier',
                'matchStatus',
                'currentParticipantType',
                'quotationCards',
                'compartments.cards',
                'tokenInventories',
            ]);
        });
    }
}
