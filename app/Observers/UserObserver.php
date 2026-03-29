<?php

namespace App\Observers;

use App\Models\PlayerRank;
use App\Models\User;

class UserObserver
{
    public function saving(User $user): void
    {
        $eligibleRank = PlayerRank::query()
            ->eligibleForXp((int) $user->total_xp)
            ->first();

        if (! $eligibleRank) {
            return;
        }

        $currentRankId = $user->player_rank_id ?? $user->getOriginal('player_rank_id');

        if ($currentRankId) {
            $currentRank = PlayerRank::query()->find($currentRankId);

            if ($currentRank && $currentRank->min_xp > $eligibleRank->min_xp) {
                return;
            }
        }

        $user->player_rank_id = $eligibleRank->id;
    }
}
