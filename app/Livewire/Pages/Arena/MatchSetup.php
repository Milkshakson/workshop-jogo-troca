<?php

namespace App\Livewire\Pages\Arena;

use App\Models\DifficultyTier;
use App\Models\GameMatch;
use App\Models\QuotationCard;
use App\Models\User;
use App\Services\MatchInitializationService;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Component;

class MatchSetup extends Component
{
    public User $player;

    /**
     * @var array<int>
     */
    public array $selectedQuotationCardIds = [];

    public ?int $selectedDifficultyTierId = null;

    public function mount(): void
    {
        $this->player = auth()->user();
    }

    public function toggleQuotationCardSelection(int $quotationCardId): void
    {
        if (in_array($quotationCardId, $this->selectedQuotationCardIds, true)) {
            $this->selectedQuotationCardIds = array_values(array_filter(
                $this->selectedQuotationCardIds,
                fn (int $selectedQuotationCardId): bool => $selectedQuotationCardId !== $quotationCardId,
            ));

            return;
        }

        if (count($this->selectedQuotationCardIds) === 2) {
            array_shift($this->selectedQuotationCardIds);
        }

        $this->selectedQuotationCardIds[] = $quotationCardId;
    }

    public function selectDifficultyTier(int $difficultyTierId): void
    {
        $this->selectedDifficultyTierId = $difficultyTierId;
    }

    public function startMatch(MatchInitializationService $matchInitializationService): void
    {
        if ($this->ongoingMatch) {
            $this->redirect(url('/arena/match/'.$this->ongoingMatch->id), navigate: true);

            return;
        }

        if (! $this->canStartMatch) {
            throw ValidationException::withMessages([
                'match_setup' => 'Selecione 2 cotações e 1 nível de desafio para iniciar a partida.',
            ]);
        }

        $match = $matchInitializationService->createMatch(
            user: $this->player,
            quotationCardIds: $this->selectedQuotationCardIds,
            difficultyTierId: $this->selectedDifficultyTierId,
        );

        $this->redirect(url('/arena/match/'.$match->id), navigate: true);
    }

    #[Computed]
    public function quotationCards()
    {
        return QuotationCard::query()
            ->with([
                'trades' => fn ($query) => $query
                    ->orderBy('sort_order')
                    ->with([
                        'items' => fn ($itemsQuery) => $itemsQuery
                            ->with(['tradeSide', 'tokenColor'])
                            ->orderBy('trade_side_id')
                            ->orderBy('token_color_id'),
                        'leftItems' => fn ($itemsQuery) => $itemsQuery
                            ->with('tokenColor')
                            ->orderBy('token_color_id'),
                        'rightItems' => fn ($itemsQuery) => $itemsQuery
                            ->with('tokenColor')
                            ->orderBy('token_color_id'),
                    ]),
            ])
            ->orderBy('number')
            ->get();
    }

    #[Computed]
    public function difficultyTiers()
    {
        return DifficultyTier::query()
            ->orderBy('sort_order')
            ->get();
    }

    #[Computed]
    public function ongoingMatch(): ?GameMatch
    {
        return $this->player->matches()
            ->whereHas('matchStatus', fn ($query) => $query->inProgress())
            ->latest('id')
            ->first();
    }

    #[Computed]
    public function canStartMatch(): bool
    {
        return count($this->selectedQuotationCardIds) === 2 && $this->selectedDifficultyTierId !== null;
    }

    public function render(): View
    {
        return view('pages.arena.match-setup', [
            'sidebarCurrent' => 'arena',
            'topbarTitle' => 'Configuração da Partida',
            'topbarSubtitle' => 'Escolha 2 cotações de mercado e defina a dificuldade antes de entrar na arena.',
        ])->title('Nova Partida');
    }
}
