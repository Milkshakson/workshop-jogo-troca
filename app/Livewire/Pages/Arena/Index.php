<?php

namespace App\Livewire\Pages\Arena;

use App\Models\GameMatch;
use App\Models\PlayerRank;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Index extends Component
{
    public User $player;

    public function mount(): void
    {
        $this->player = auth()->user();
    }

    #[Computed]
    public function currentRank(): ?PlayerRank
    {
        return PlayerRank::query()
            ->eligibleForXp($this->player->total_xp)
            ->first();
    }

    #[Computed]
    public function nextRank(): ?PlayerRank
    {
        return PlayerRank::query()
            ->where('min_xp', '>', $this->player->total_xp)
            ->orderBy('min_xp')
            ->first();
    }

    #[Computed]
    public function xpProgressPercentage(): int
    {
        if (! $this->currentRank || ! $this->nextRank) {
            return 100;
        }

        $xpWindow = $this->nextRank->min_xp - $this->currentRank->min_xp;

        if ($xpWindow <= 0) {
            return 100;
        }

        $earnedXpWithinWindow = $this->player->total_xp - $this->currentRank->min_xp;

        return (int) round(max(min(($earnedXpWithinWindow / $xpWindow) * 100, 100), 0));
    }

    #[Computed]
    public function ongoingMatch(): ?GameMatch
    {
        return $this->player->matches()
            ->whereHas('matchStatus', fn ($query) => $query->inProgress())
            ->latest('id')
            ->first();
    }

    public function render(): View
    {
        return view('pages.arena.index', [
            'sidebarCurrent' => 'arena',
            'topbarTitle' => 'Arena TROCA',
            'topbarSubtitle' => 'Painel de comando para iniciar ou retomar sua próxima partida.',
        ])->title('Arena TROCA');
    }
}
