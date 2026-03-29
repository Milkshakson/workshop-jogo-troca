@props([
    'quotationCard',
    'availableTradeDirections' => [],
    'playerTurn' => false,
    'playerActed' => false,
])

@php
    $trades = $quotationCard->trades->sortBy('sort_order');
@endphp

<article class="rounded-[1.8rem] border border-border-soft bg-surface-soft/70 p-5" data-testid="quotation-card">
    <div class="flex items-start justify-between gap-4">
        <div class="space-y-1">
            <p class="font-label text-[10px] uppercase tracking-[0.22em] text-primary">Cotação {{ $quotationCard->number }}</p>
            <h3 class="font-headline text-xl font-black uppercase tracking-[0.14em] text-text">{{ $quotationCard->name }}</h3>
            <p class="text-sm text-text-muted">{{ $quotationCard->description }}</p>
        </div>

        <span class="rounded-full border border-border-soft px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted">
            {{ $trades->count() }} trocas
        </span>
    </div>

    <div class="mt-5 space-y-3">
        @foreach ($trades as $trade)
            @php
                $isLeftToRightAvailable = ($availableTradeDirections[$trade->id.':left_to_right'] ?? false) && $playerTurn && ! $playerActed;
                $isRightToLeftAvailable = ($availableTradeDirections[$trade->id.':right_to_left'] ?? false) && $playerTurn && ! $playerActed;
                $isAvailable = $isLeftToRightAvailable || $isRightToLeftAvailable;
                $leftTotal = $trade->leftItems->sum('quantity');
                $rightTotal = $trade->rightItems->sum('quantity');
                [$tradeTypeLabel, $tradeTypeClass] = match (true) {
                    $rightTotal > $leftTotal => ['Bônus', 'border-success/30 bg-success/10 text-success'],
                    $trade->rightItems->count() > 1 => ['Especial', 'border-warning/30 bg-warning/10 text-warning'],
                    default => ['Padrão', 'border-border-soft bg-background/40 text-text-muted'],
                };
            @endphp

            <div class="rounded-[1.4rem] border px-4 py-4 transition duration-200 {{ $isAvailable
                ? 'border-primary/25 bg-background/55'
                : 'border-border-soft bg-background/25 opacity-70' }}">
                <div class="flex items-start justify-between gap-3">
                    <span class="rounded-full border px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] {{ $tradeTypeClass }}">
                        {{ $tradeTypeLabel }}
                    </span>

                    <span class="text-xs text-text-muted">
                        {{ $isAvailable ? 'Troca disponível' : 'Troca indisponível' }}
                    </span>
                </div>

                <div class="mt-4 grid gap-3 xl:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] xl:items-center">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($trade->leftItems as $item)
                            <span class="inline-flex items-center gap-2 rounded-full border border-border-soft bg-surface px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-text">
                                <span>{{ $item->quantity }}x</span>
                                <x-token-dot :color="$item->tokenColor->slug" size="sm" />
                            </span>
                        @endforeach
                    </div>

                    <span class="material-symbols-outlined justify-self-center text-lg text-primary" aria-hidden="true">swap_horiz</span>

                    <div class="flex flex-wrap items-center gap-2 xl:justify-end">
                        @foreach ($trade->rightItems as $item)
                            <span class="inline-flex items-center gap-2 rounded-full border border-border-soft bg-surface px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-text">
                                <span>{{ $item->quantity }}x</span>
                                <x-token-dot :color="$item->tokenColor->slug" size="sm" />
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <x-button
                        type="button"
                        :variant="$isLeftToRightAvailable ? 'primary' : 'secondary'"
                        wire:click="executeTrade({{ $trade->id }}, 'left_to_right')"
                        data-testid="execute-trade-{{ $trade->id }}-left_to_right"
                        :disabled="! $isLeftToRightAvailable"
                    >
                        Esquerda → Direita
                    </x-button>

                    <x-button
                        type="button"
                        :variant="$isRightToLeftAvailable ? 'primary' : 'secondary'"
                        wire:click="executeTrade({{ $trade->id }}, 'right_to_left')"
                        data-testid="execute-trade-{{ $trade->id }}-right_to_left"
                        :disabled="! $isRightToLeftAvailable"
                    >
                        Direita → Esquerda
                    </x-button>
                </div>
            </div>
        @endforeach
    </div>
</article>
