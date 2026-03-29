<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\MatchResultType;
use App\Models\MatchStatus;
use Illuminate\Support\Facades\DB;

class MatchFinalizationService
{
    public function finalizeMatch(GameMatch $match): void
    {
        $match->loadMissing('difficultyTier', 'matchStatus', 'user');

        if ($match->matchStatus?->slug === 'completed') {
            return;
        }

        $resultSlug = $this->determineResultSlug($match);
        $matchResultTypeId = MatchResultType::query()->where('slug', $resultSlug)->valueOrFail('id');
        $completedStatusId = MatchStatus::query()->completed()->valueOrFail('id');
        $xpEarned = $this->calculateXp($match, $resultSlug);
        $totalXp = $match->user->total_xp + $xpEarned;

        DB::transaction(function () use (
            $completedStatusId,
            $match,
            $matchResultTypeId,
            $totalXp,
            $xpEarned,
        ): void {
            $match->user->update([
                'total_xp' => $totalXp,
            ]);

            $match->update([
                'match_status_id' => $completedStatusId,
                'match_result_type_id' => $matchResultTypeId,
                'xp_earned' => $xpEarned,
                'completed_at' => now(),
            ]);
        });
    }

    private function determineResultSlug(GameMatch $match): string
    {
        if ($match->player_score > $match->ai_score) {
            return 'player_win';
        }

        if ($match->ai_score > $match->player_score) {
            return 'ai_win';
        }

        if ($match->player_cards_purchased < $match->ai_cards_purchased) {
            return 'player_win';
        }

        if ($match->ai_cards_purchased < $match->player_cards_purchased) {
            return 'ai_win';
        }

        return 'draw';
    }

    private function calculateXp(GameMatch $match, string $resultSlug): int
    {
        return $match->difficultyTier->base_xp_reward + match ($resultSlug) {
            'player_win' => $match->difficultyTier->win_bonus_xp,
            default => 0,
        };
    }
}
