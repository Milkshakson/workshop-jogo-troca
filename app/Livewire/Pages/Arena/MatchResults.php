<?php

namespace App\Livewire\Pages\Arena;

use App\Models\Card;
use App\Models\GameMatch;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class MatchResults extends Component
{
    public GameMatch $match;

    public function mount(GameMatch $match): void
    {
        $this->match = GameMatch::query()
            ->with([
                'difficultyTier',
                'matchStatus',
                'matchResultType',
                'turns.participantType',
                'turns.turnActionType',
            ])
            ->findOrFail($match->id);

        abort_unless($this->match->user_id === auth()->id(), 403);
        abort_unless($this->match->matchStatus->slug === 'completed', 404);
    }

    #[Computed]
    public function resultLabel(): string
    {
        return match ($this->match->matchResultType?->slug) {
            'player_win' => 'Vitória do jogador',
            'ai_win' => 'Vitória da IA',
            'draw' => 'Empate',
            default => 'Partida concluída',
        };
    }

    #[Computed]
    public function playerPurchases(): Collection
    {
        return $this->buildPurchaseBreakdownFor('player');
    }

    #[Computed]
    public function aiPurchases(): Collection
    {
        return $this->buildPurchaseBreakdownFor('ai');
    }

    public function render(): View
    {
        return view('pages.arena.match-results', [
            'sidebarCurrent' => 'arena',
            'topbarTitle' => 'Resultado da Partida',
            'topbarSubtitle' => 'Fechamento da rodada e placar final.',
        ])->title('Resultado da Partida #'.$this->match->id);
    }

    private function buildPurchaseBreakdownFor(string $participantSlug): Collection
    {
        $purchaseTurns = $this->match->turns
            ->where('turnActionType.slug', 'purchase_card')
            ->where('participantType.slug', $participantSlug)
            ->values();

        $cards = Card::query()
            ->whereIn('id', $purchaseTurns->pluck('action_data.card_id')->filter()->unique()->all())
            ->get()
            ->keyBy('id');

        return $purchaseTurns
            ->map(function ($turn) use ($cards): array {
                $card = $cards->get($turn->action_data['card_id'] ?? null);

                return [
                    'card_label' => 'Carta #'.($card?->number ?? $turn->action_data['card_number'] ?? '?'),
                    'star_count' => $card?->star_count ?? 0,
                    'remaining_tokens' => (int) ($turn->action_data['remaining_tokens'] ?? 0),
                    'points_scored' => (int) ($turn->action_data['points_scored'] ?? 0),
                ];
            })
            ->values();
    }
}
