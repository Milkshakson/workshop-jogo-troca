<?php

namespace App\Livewire\Pages\Arena;

use App\Models\GameMatch;
use App\Models\MatchCompartmentCard;
use App\Models\MatchTurn;
use App\Models\ParticipantType;
use App\Models\QuotationCardTrade;
use App\Models\TokenColor;
use App\Services\CardPurchaseService;
use App\Services\DiceService;
use App\Services\TradeService;
use App\Services\TurnService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Component;

class MatchBoard extends Component
{
    public GameMatch $match;

    public int $playerParticipantTypeId;

    public ?string $lastRollResult = null;

    public ?string $pendingFreeRollResult = null;

    public bool $showFreeRollColorModal = false;

    public ?int $lastPointsEarned = null;

    public function mount(GameMatch $match): void
    {
        $this->playerParticipantTypeId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

        $this->loadMatch($match->id);

        abort_unless($this->match->user_id === auth()->id(), 403);

        if ($this->match->matchStatus->slug === 'completed') {
            $this->redirect(url('/arena/match/'.$this->match->id.'/results'), navigate: true);
        }
    }

    public function rollDice(DiceService $diceService): void
    {
        $this->resetErrorBag();

        if (! $this->canRollDice) {
            $this->registerActionError('Não é possível lançar o dado neste momento.');

            return;
        }

        $this->lastRollResult = $diceService->roll();

        if ($this->lastRollResult === 'free') {
            $this->pendingFreeRollResult = 'free';
            $this->showFreeRollColorModal = true;

            return;
        }

        $this->applyDiceResult($diceService, $this->lastRollResult);
    }

    public function chooseFreeRollColor(string $colorSlug, DiceService $diceService): void
    {
        $this->resetErrorBag();

        if (! $this->showFreeRollColorModal || $this->pendingFreeRollResult !== 'free') {
            $this->registerActionError('Nenhuma rolagem livre está aguardando escolha de cor.');

            return;
        }

        $this->applyDiceResult($diceService, $colorSlug, true);
    }

    public function executeTrade(int $quotationCardTradeId, string $direction, TradeService $tradeService): void
    {
        $this->resetErrorBag();

        try {
            $tradeService->executeTrade(
                $this->match,
                $this->playerParticipantTypeId,
                $quotationCardTradeId,
                $direction,
            );
        } catch (ValidationException $exception) {
            $this->registerActionError(collect($exception->errors())->flatten()->first() ?? 'Não foi possível executar a troca.');

            return;
        }

        $this->loadMatch($this->match->id);
    }

    public function purchaseCard(int $matchCompartmentCardId, CardPurchaseService $cardPurchaseService): void
    {
        $this->resetErrorBag();

        try {
            $this->lastPointsEarned = $cardPurchaseService->purchaseCard(
                $this->match,
                $this->playerParticipantTypeId,
                $matchCompartmentCardId,
            );
        } catch (ValidationException $exception) {
            $this->registerActionError(collect($exception->errors())->flatten()->first() ?? 'Não foi possível comprar a carta.');

            return;
        }

        session()->flash('success', 'Carta comprada com sucesso. Você marcou '.$this->lastPointsEarned.' pontos.');

        $this->loadMatch($this->match->id);
        $this->redirectToResultsIfCompleted();
    }

    public function endTurn(TurnService $turnService): void
    {
        $this->resetErrorBag();

        try {
            $turnService->endTurn($this->match);
        } catch (ValidationException $exception) {
            $this->registerActionError(collect($exception->errors())->flatten()->first() ?? 'Não foi possível encerrar o turno.');

            return;
        }

        $this->loadMatch($this->match->id);
        $this->redirectToResultsIfCompleted();
    }

    #[Computed]
    public function playerTokenInventories(): Collection
    {
        return $this->match->tokenInventories
            ->filter(fn ($inventory) => $inventory->participantType->slug === 'player')
            ->sortBy('token_color_id')
            ->values();
    }

    #[Computed]
    public function playerTokenCounts(): Collection
    {
        return $this->playerTokenInventories
            ->mapWithKeys(fn ($inventory) => [$inventory->tokenColor->slug => $inventory->quantity]);
    }

    #[Computed]
    public function totalPlayerTokens(): int
    {
        return $this->playerTokenInventories->sum('quantity');
    }

    #[Computed]
    public function playerExceedsTokenLimit(): bool
    {
        return $this->totalPlayerTokens > 10;
    }

    #[Computed]
    public function isPlayerTurn(): bool
    {
        return $this->match->currentParticipantType?->slug === 'player';
    }

    #[Computed]
    public function canRollDice(): bool
    {
        return $this->isPlayerTurn
            && ! $this->match->has_acted_this_turn
            && ! $this->showFreeRollColorModal
            && $this->pendingFreeRollResult === null;
    }

    #[Computed]
    public function faceUpCompartments(): Collection
    {
        return $this->match->compartments
            ->sortBy('position')
            ->values();
    }

    #[Computed]
    public function matchSummary(): array
    {
        $turns = $this->match->turns;

        return [
            [
                'label' => 'Ações totais',
                'value' => $turns->count(),
                'icon' => 'data_usage',
                'tone' => 'primary',
            ],
            [
                'label' => 'Lançamentos',
                'value' => $turns->where('turnActionType.slug', 'roll_dice')->count(),
                'icon' => 'casino',
                'tone' => 'success',
            ],
            [
                'label' => 'Trocas',
                'value' => $turns->where('turnActionType.slug', 'trade')->count(),
                'icon' => 'swap_horiz',
                'tone' => 'warning',
            ],
        ];
    }

    #[Computed]
    public function recentHistory(): array
    {
        return $this->match->turns
            ->sortByDesc(fn (MatchTurn $turn) => $turn->created_at?->timestamp ?? $turn->id)
            ->take(8)
            ->values()
            ->map(fn (MatchTurn $turn) => $this->formatHistoryEntry($turn))
            ->all();
    }

    #[Computed]
    public function objectiveCard(): ?MatchCompartmentCard
    {
        return $this->faceUpCompartments
            ->map(fn ($compartment) => $compartment->faceUpCard)
            ->filter()
            ->sortByDesc(fn (MatchCompartmentCard $card) => $this->objectivePriority($card))
            ->first();
    }

    #[Computed]
    public function objectiveProgress(): array
    {
        if (! $this->objectiveCard) {
            return [];
        }

        return $this->objectiveCard->card->tokens
            ->sortBy('token_color_id')
            ->values()
            ->map(function ($token): array {
                $owned = (int) $this->playerTokenCounts->get($token->tokenColor->slug, 0);

                return [
                    'color' => $token->tokenColor->slug,
                    'label' => $this->tokenColorLabel($token->tokenColor->slug),
                    'required' => $token->quantity,
                    'owned' => min($owned, $token->quantity),
                    'available' => $owned,
                ];
            })
            ->all();
    }

    #[Computed]
    public function availableTradeDirections(): array
    {
        $playerTokenCounts = $this->playerTokenCounts;

        return $this->match->quotationCards
            ->flatMap(fn ($quotationCard) => $quotationCard->trades)
            ->flatMap(function (QuotationCardTrade $trade) use ($playerTokenCounts): array {
                return [
                    $trade->id.':left_to_right' => $this->canExecuteTrade($trade->leftItems, $playerTokenCounts),
                    $trade->id.':right_to_left' => $this->canExecuteTrade($trade->rightItems, $playerTokenCounts),
                ];
            })
            ->all();
    }

    #[Computed]
    public function purchasableCardIds(): array
    {
        return $this->faceUpCompartments
            ->map(fn ($compartment) => $compartment->faceUpCard)
            ->filter()
            ->filter(fn (MatchCompartmentCard $matchCompartmentCard) => $this->canPurchaseCard($matchCompartmentCard))
            ->pluck('id')
            ->all();
    }

    #[Computed]
    public function canEndTurn(): bool
    {
        return $this->isPlayerTurn
            && $this->match->has_acted_this_turn
            && ! $this->playerExceedsTokenLimit;
    }

    public function render(): View
    {
        return view('pages.arena.match-board', [
            'sidebarCurrent' => 'arena',
            'topbarTitle' => 'Tabuleiro da Partida',
            'topbarSubtitle' => 'Visão tática do turno, das cartas ativas e do histórico recente.',
        ])->title('Partida #'.$this->match->id);
    }

    protected function objectivePriority(MatchCompartmentCard $matchCompartmentCard): int
    {
        $progress = $matchCompartmentCard->card->tokens
            ->sum(function ($token): int {
                return min(
                    (int) $this->playerTokenCounts->get($token->tokenColor->slug, 0),
                    $token->quantity,
                );
            });

        return ($progress * 100) + ($matchCompartmentCard->card->star_count * 10) + (10 - $matchCompartmentCard->compartment->position);
    }

    protected function canExecuteTrade(Collection $tradeItems, Collection $playerTokenCounts): bool
    {
        return $tradeItems->every(
            fn ($item) => (int) $playerTokenCounts->get($item->tokenColor->slug, 0) >= $item->quantity
        );
    }

    protected function canPurchaseCard(MatchCompartmentCard $matchCompartmentCard): bool
    {
        if (! $this->isPlayerTurn || ! $this->match->has_acted_this_turn) {
            return false;
        }

        return $matchCompartmentCard->card->tokens->every(
            fn ($token) => (int) $this->playerTokenCounts->get($token->tokenColor->slug, 0) >= $token->quantity
        );
    }

    protected function loadMatch(int $matchId): void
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
                'compartments.faceUpCard.compartment',
                'tokenInventories.participantType',
                'tokenInventories.tokenColor',
                'turns.participantType',
                'turns.turnActionType',
            ])
            ->findOrFail($matchId);
    }

    protected function applyDiceResult(DiceService $diceService, string $colorSlug, bool $fromFreeRoll = false): void
    {
        try {
            $diceService->applyRoll($this->match, $this->playerParticipantTypeId, $colorSlug);
        } catch (ValidationException $exception) {
            $this->registerActionError(collect($exception->errors())->flatten()->first() ?? 'Não foi possível aplicar a rolagem.');

            return;
        }

        if ($fromFreeRoll) {
            $this->syncFreeRollActionData($colorSlug);
            $this->lastRollResult = 'free';
        }

        $this->pendingFreeRollResult = null;
        $this->showFreeRollColorModal = false;

        $this->loadMatch($this->match->id);
    }

    protected function syncFreeRollActionData(string $colorSlug): void
    {
        $tokenColorId = TokenColor::query()->where('slug', $colorSlug)->valueOrFail('id');

        $this->match->turns()
            ->latest('id')
            ->firstOrFail()
            ->update([
                'action_data' => [
                    'dice_result' => 'free',
                    'color_chosen' => $colorSlug,
                    'token_color_id' => $tokenColorId,
                ],
            ]);
    }

    protected function registerActionError(string $message): void
    {
        $this->addError('match_action', $message);
        session()->flash('error', $message);
    }

    protected function redirectToResultsIfCompleted(): void
    {
        if ($this->match->matchStatus->slug === 'completed') {
            $this->redirect(route('arena.match.results', $this->match), navigate: true);
        }
    }

    protected function formatHistoryEntry(MatchTurn $turn): array
    {
        $actionSlug = $turn->turnActionType->slug;
        $actionData = $turn->action_data ?? [];

        return match ($actionSlug) {
            'roll_dice' => [
                'title' => 'Lançou o dado',
                'description' => $this->formatRollDescription($actionData),
                'icon' => 'casino',
                'tone' => 'success',
                'participant' => $this->participantLabel($turn->participantType->slug),
            ],
            'trade' => [
                'title' => 'Troca concluída',
                'description' => $this->formatTradeDescription($actionData),
                'icon' => 'swap_horiz',
                'tone' => 'warning',
                'participant' => $this->participantLabel($turn->participantType->slug),
            ],
            'purchase_card' => [
                'title' => 'Carta comprada',
                'description' => $this->formatPurchaseDescription($actionData),
                'icon' => 'shopping_bag',
                'tone' => 'primary',
                'participant' => $this->participantLabel($turn->participantType->slug),
            ],
            'return_tokens' => [
                'title' => 'Fichas devolvidas',
                'description' => $this->formatReturnedTokensDescription($actionData),
                'icon' => 'backspace',
                'tone' => 'danger',
                'participant' => $this->participantLabel($turn->participantType->slug),
            ],
            default => [
                'title' => 'Ação registrada',
                'description' => 'A partida recebeu uma atualização de estado.',
                'icon' => 'schedule',
                'tone' => 'primary',
                'participant' => $this->participantLabel($turn->participantType->slug),
            ],
        };
    }

    protected function formatRollDescription(array $actionData): string
    {
        if (($actionData['dice_result'] ?? null) === 'free' && isset($actionData['color_chosen'])) {
            return 'Rolou livre e recebeu 1 ficha '.str($this->tokenColorLabel($actionData['color_chosen']))->lower().'.';
        }

        if (isset($actionData['dice_result'])) {
            return 'Recebeu 1 ficha '.str($this->tokenColorLabel($actionData['dice_result']))->lower().'.';
        }

        return 'Recebeu uma nova ficha pela rolagem.';
    }

    protected function formatTradeDescription(array $actionData): string
    {
        $tokensGiven = $this->formatTokenMap($actionData['tokens_given'] ?? []);
        $tokensReceived = $this->formatTokenMap($actionData['tokens_received'] ?? []);

        if ($tokensGiven !== '' && $tokensReceived !== '') {
            return 'Trocou '.$tokensGiven.' por '.$tokensReceived.'.';
        }

        return 'Concluiu uma troca usando uma carta de cotação.';
    }

    protected function formatPurchaseDescription(array $actionData): string
    {
        $cardLabel = isset($actionData['card_id']) ? 'carta #'.$actionData['card_id'] : 'uma carta';
        $pointsLabel = isset($actionData['points_scored']) ? ' e marcou '.$actionData['points_scored'].' pontos' : '';

        return 'Comprou '.$cardLabel.$pointsLabel.'.';
    }

    protected function formatReturnedTokensDescription(array $actionData): string
    {
        $returned = $this->formatTokenMap($actionData['tokens_returned'] ?? []);

        if ($returned !== '') {
            return 'Devolveu '.$returned.' ao estoque.';
        }

        return 'Devolveu fichas excedentes ao estoque.';
    }

    protected function formatTokenMap(array $tokens): string
    {
        return collect($tokens)
            ->filter(fn ($quantity) => (int) $quantity > 0)
            ->map(function ($quantity, $color): string {
                return $quantity.' '.$this->tokenColorLabel($color);
            })
            ->implode(', ');
    }

    protected function tokenColorLabel(string $slug): string
    {
        return match ($slug) {
            'red' => 'Vermelha',
            'green' => 'Verde',
            'white' => 'Branca',
            'yellow' => 'Amarela',
            default => 'Azul',
        };
    }

    protected function participantLabel(string $slug): string
    {
        return match ($slug) {
            'ai' => 'IA',
            default => 'Jogador',
        };
    }
}
