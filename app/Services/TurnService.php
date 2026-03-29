<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\ParticipantType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TurnService
{
    public function __construct(
        private readonly AiOpponentService $aiOpponentService,
        private readonly MatchFinalizationService $matchFinalizationService,
        private readonly TokenLimitService $tokenLimitService,
    ) {}

    /**
     * @return array{
     *     current_participant:string,
     *     has_acted:bool,
     *     can_end_turn:bool,
     *     is_over_limit:bool
     * }
     */
    public function getCurrentTurnState(GameMatch $match): array
    {
        $match->loadMissing('currentParticipantType', 'matchStatus');

        $isOverLimit = $match->current_participant_type_id
            ? $this->tokenLimitService->isOverLimit($match, $match->current_participant_type_id)
            : false;

        return [
            'current_participant' => $match->currentParticipantType?->slug ?? 'unknown',
            'has_acted' => $match->has_acted_this_turn,
            'can_end_turn' => $match->matchStatus->slug !== 'completed'
                && $match->has_acted_this_turn
                && ! $isOverLimit,
            'is_over_limit' => $isOverLimit,
        ];
    }

    public function endTurn(GameMatch $match): void
    {
        $fullMatch = GameMatch::query()
            ->with(['difficultyTier', 'matchStatus'])
            ->findOrFail($match->id);

        $this->ensureCanEndTurn($fullMatch);

        if ($fullMatch->compartments_emptied >= 2) {
            $this->matchFinalizationService->finalizeMatch($fullMatch);

            return;
        }

        $nextParticipantId = $this->resolveNextParticipantId($fullMatch->current_participant_type_id);

        DB::transaction(function () use ($fullMatch, $nextParticipantId): void {
            $fullMatch->update([
                'current_participant_type_id' => $nextParticipantId,
                'current_turn_number' => $fullMatch->current_turn_number + 1,
                'has_acted_this_turn' => false,
            ]);
        });

        $fullMatch->refresh();
        $fullMatch->loadMissing('difficultyTier', 'currentParticipantType', 'matchStatus');

        if ($fullMatch->currentParticipantType?->slug === 'ai') {
            $this->aiOpponentService->executeTurn($fullMatch, $fullMatch->difficultyTier);
        }
    }

    private function ensureCanEndTurn(GameMatch $match): void
    {
        if ($match->matchStatus->slug === 'completed') {
            throw ValidationException::withMessages([
                'match' => 'A partida já foi encerrada.',
            ]);
        }

        if (! $match->has_acted_this_turn) {
            throw ValidationException::withMessages([
                'turn' => 'Você precisa realizar a ação principal antes de encerrar o turno.',
            ]);
        }

        if ($this->tokenLimitService->isOverLimit($match, $match->current_participant_type_id)) {
            throw ValidationException::withMessages([
                'tokens' => 'Você precisa devolver as fichas excedentes antes de encerrar o turno.',
            ]);
        }
    }

    private function resolveNextParticipantId(int $currentParticipantTypeId): int
    {
        $currentParticipantSlug = ParticipantType::query()
            ->where('id', $currentParticipantTypeId)
            ->valueOrFail('slug');

        $nextParticipantSlug = match ($currentParticipantSlug) {
            'player' => 'ai',
            default => 'player',
        };

        return ParticipantType::query()->where('slug', $nextParticipantSlug)->valueOrFail('id');
    }
}
