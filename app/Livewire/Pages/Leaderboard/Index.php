<?php

namespace App\Livewire\Pages\Leaderboard;

use App\Models\MatchResultType;
use App\Models\MatchStatus;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Computed]
    public function players(): LengthAwarePaginator
    {
        $completedStatusId = MatchStatus::query()->completed()->valueOrFail('id');
        $playerWinResultTypeId = MatchResultType::query()->where('slug', 'player_win')->valueOrFail('id');

        return User::query()
            ->with('playerRank')
            ->withCount([
                'matches as completed_matches_count' => fn ($query) => $query->where('match_status_id', $completedStatusId),
                'matches as player_wins_count' => fn ($query) => $query
                    ->where('match_status_id', $completedStatusId)
                    ->where('match_result_type_id', $playerWinResultTypeId),
            ])
            ->orderByDesc('total_xp')
            ->orderBy('id')
            ->paginate(20);
    }

    public function render(): View
    {
        return view('pages.leaderboard.index', [
            'sidebarCurrent' => 'leaderboard',
            'topbarTitle' => 'Leaderboard',
            'topbarSubtitle' => 'Ranking geral dos pilotos com base na experiência acumulada.',
        ])->title('Leaderboard');
    }
}
