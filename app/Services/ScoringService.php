<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\ScoringRule;

class ScoringService
{
    public function calculatePoints(int $remainingTokens, int $cardStarCount, int $compartmentStarBonuses): int
    {
        $effectiveStarCount = min($cardStarCount + $compartmentStarBonuses, 2);

        return (int) ScoringRule::query()
            ->where('star_count', $effectiveStarCount)
            ->where('min_remaining_tokens', '<=', $remainingTokens)
            ->where(function ($query) use ($remainingTokens): void {
                $query
                    ->whereNull('max_remaining_tokens')
                    ->orWhere('max_remaining_tokens', '>=', $remainingTokens);
            })
            ->orderByDesc('min_remaining_tokens')
            ->valueOrFail('points');
    }

    public function getActiveStarBonuses(GameMatch $match): int
    {
        return $match->compartments()
            ->where('is_star_bonus_active', true)
            ->count();
    }
}
