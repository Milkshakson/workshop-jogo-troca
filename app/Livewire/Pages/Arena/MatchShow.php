<?php

namespace App\Livewire\Pages\Arena;

use App\Models\GameMatch;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class MatchShow extends Component
{
    public GameMatch $match;

    public function mount(int $match): void
    {
        $this->match = GameMatch::query()
            ->with([
                'difficultyTier',
                'matchStatus',
                'currentParticipantType',
                'quotationCards.trades.leftItems.tokenColor',
                'quotationCards.trades.rightItems.tokenColor',
                'compartments.cards.card.tokens.tokenColor',
                'compartments.faceUpCard.card.tokens.tokenColor',
                'tokenInventories.participantType',
                'tokenInventories.tokenColor',
            ])
            ->findOrFail($match);

        abort_unless($this->match->user_id === auth()->id(), 404);
    }

    public function render(): View
    {
        return view('pages.arena.match-show', [
            'sidebarCurrent' => 'arena',
            'topbarTitle' => 'Tabuleiro da Partida',
            'topbarSubtitle' => 'Estado inicial da rodada, cotações ativas e compartimentos distribuídos.',
        ])->title('Partida #'.$this->match->id);
    }
}
