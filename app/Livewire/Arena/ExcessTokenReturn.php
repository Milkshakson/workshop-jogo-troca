<?php

namespace App\Livewire\Arena;

use App\Models\GameMatch;
use App\Models\ParticipantType;
use App\Services\TokenLimitService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ExcessTokenReturn extends Component
{
    public int $matchId;

    public array $tokenItems = [];

    public array $availableTokenIds = [];

    public array $returnTokenIds = [];

    public int $playerParticipantTypeId;

    public function mount(int $matchId): void
    {
        $this->matchId = $matchId;
        $this->playerParticipantTypeId = ParticipantType::query()->where('slug', 'player')->valueOrFail('id');

        $this->synchronizeTokenState();
    }

    #[Computed]
    public function totalTokens(): int
    {
        return count($this->availableTokenIds) + count($this->returnTokenIds);
    }

    #[Computed]
    public function tokensToReturn(): int
    {
        return max($this->totalTokens - 10, 0);
    }

    #[Computed]
    public function availableTokens(): Collection
    {
        return collect($this->availableTokenIds)
            ->map(fn (string $tokenId) => $this->tokenItems[$tokenId])
            ->values();
    }

    #[Computed]
    public function returnTokens(): Collection
    {
        return collect($this->returnTokenIds)
            ->map(fn (string $tokenId) => $this->tokenItems[$tokenId])
            ->values();
    }

    public function sortToken(string $tokenId, int $position, string $zone): void
    {
        $this->availableTokenIds = array_values(array_diff($this->availableTokenIds, [$tokenId]));
        $this->returnTokenIds = array_values(array_diff($this->returnTokenIds, [$tokenId]));

        $position = max(0, $position);

        if ($zone === 'return') {
            array_splice($this->returnTokenIds, min($position, count($this->returnTokenIds)), 0, [$tokenId]);

            return;
        }

        array_splice($this->availableTokenIds, min($position, count($this->availableTokenIds)), 0, [$tokenId]);
    }

    public function confirmReturn(TokenLimitService $tokenLimitService): void
    {
        if ($this->tokensToReturn === 0) {
            return;
        }

        if (count($this->returnTokenIds) !== $this->tokensToReturn) {
            $this->addError('return', 'Selecione exatamente a quantidade de fichas que precisa ser devolvida.');

            return;
        }

        $tokensReturned = collect($this->returnTokenIds)
            ->map(fn (string $tokenId) => $this->tokenItems[$tokenId]['color'])
            ->countBy()
            ->all();

        try {
            $tokenLimitService->returnTokens($this->match(), $this->playerParticipantTypeId, $tokensReturned);
        } catch (ValidationException $exception) {
            $this->addError('return', collect($exception->errors())->flatten()->first() ?? 'Não foi possível devolver as fichas.');

            return;
        }

        $this->resetErrorBag();
        session()->flash('success', 'Fichas excedentes devolvidas com sucesso.');

        $this->synchronizeTokenState();
    }

    public function render(): View
    {
        return view('livewire.arena.excess-token-return');
    }

    protected function synchronizeTokenState(): void
    {
        $this->tokenItems = [];
        $this->availableTokenIds = [];
        $this->returnTokenIds = [];

        $this->match()
            ->tokenInventories
            ->sortBy('token_color_id')
            ->each(function ($inventory): void {
                foreach (range(1, $inventory->quantity) as $index) {
                    $tokenId = $inventory->tokenColor->slug.'-'.$index.'-'.$inventory->id;

                    $this->tokenItems[$tokenId] = [
                        'id' => $tokenId,
                        'color' => $inventory->tokenColor->slug,
                        'label' => match ($inventory->tokenColor->slug) {
                            'red' => 'Vermelha',
                            'green' => 'Verde',
                            'white' => 'Branca',
                            'yellow' => 'Amarela',
                            default => 'Azul',
                        },
                    ];

                    $this->availableTokenIds[] = $tokenId;
                }
            });
    }

    protected function match(): GameMatch
    {
        $match = GameMatch::query()
            ->with([
                'tokenInventories' => fn ($query) => $query
                    ->where('participant_type_id', $this->playerParticipantTypeId)
                    ->with(['participantType', 'tokenColor']),
            ])
            ->findOrFail($this->matchId);

        abort_unless($match->user_id === auth()->id(), 403);

        return $match;
    }
}
