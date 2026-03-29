@props([
    'compartment',
    'purchasableCardIds' => [],
])

@php
    $faceUpCard = $compartment->faceUpCard;
    $remainingCards = $compartment->cards->where('is_purchased', false)->count();
    $isEmpty = $remainingCards === 0;
    $isPurchasable = $faceUpCard && in_array($faceUpCard->id, $purchasableCardIds, true);
@endphp

<article
    class="rounded-[1.8rem] border p-5 transition duration-200 {{ $isEmpty
        ? 'border-border-soft bg-background/25 opacity-55 grayscale'
        : 'border-border-soft bg-surface-soft/70 hover:border-primary/20 hover:bg-surface-soft/90' }}"
    data-testid="compartment"
>
    <div class="flex items-start justify-between gap-3">
        <div class="space-y-1">
            <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">
                Compartimento {{ $compartment->position }}
            </p>
            <h3 class="font-headline text-lg font-black uppercase tracking-[0.12em] text-text">
                {{ $isEmpty ? 'Esgotado' : 'Carta ativa' }}
            </h3>
        </div>

        <div class="flex flex-col items-end gap-2">
            @if ($compartment->is_star_bonus_active)
                <span class="rounded-full border border-warning/30 bg-warning/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-warning">
                    Bônus de estrela
                </span>
            @endif

            <span class="rounded-full border border-border-soft px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted">
                {{ $remainingCards }} restantes
            </span>
        </div>
    </div>

    @if ($faceUpCard)
        <div class="mt-5 space-y-4 rounded-[1.5rem] border border-primary/15 bg-background/45 p-4" data-testid="compartment-face-up-card">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-label text-[10px] uppercase tracking-[0.22em] text-primary">
                        Carta #{{ $faceUpCard->card->number }}
                    </p>
                    <p class="mt-1 text-sm text-text-muted">Custo total de 5 fichas para compra.</p>
                </div>

                <div class="flex items-center gap-1">
                    @for ($starIndex = 1; $starIndex <= 2; $starIndex++)
                        <span
                            class="material-symbols-outlined text-lg {{ $starIndex <= $faceUpCard->card->star_count ? 'text-warning' : 'text-border-soft' }}"
                            aria-hidden="true"
                        >
                            star
                        </span>
                    @endfor
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach ($faceUpCard->card->tokens->sortBy('token_color_id') as $token)
                    @foreach (range(1, $token->quantity) as $dotIndex)
                        <x-token-dot
                            :color="$token->tokenColor->slug"
                            size="md"
                            wire:key="compartment-{{ $compartment->id }}-token-{{ $token->id }}-{{ $dotIndex }}"
                        />
                    @endforeach
                @endforeach
            </div>

            @if ($isPurchasable)
                <x-button
                    type="button"
                    class="w-full"
                    wire:click="purchaseCard({{ $faceUpCard->id }})"
                    data-testid="buy-card-{{ $faceUpCard->id }}"
                >
                    Comprar carta
                </x-button>
            @endif
        </div>
    @else
        <div class="mt-5 rounded-[1.5rem] border border-dashed border-border-soft bg-background/35 px-4 py-8 text-center text-sm text-text-muted">
            Nenhuma carta virada para cima neste compartimento.
        </div>
    @endif
</article>
