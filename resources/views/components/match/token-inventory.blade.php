@props([
    'inventories',
    'total' => 0,
    'title' => 'Inventário',
])

@php
    $colorLabels = [
        'red' => 'Vermelha',
        'green' => 'Verde',
        'white' => 'Branca',
        'yellow' => 'Amarela',
        'blue' => 'Azul',
    ];

    $badgeClasses = match (true) {
        $total >= 10 => 'border-danger/30 bg-danger/10 text-danger',
        $total >= 8 => 'border-warning/30 bg-warning/10 text-warning',
        default => 'border-border-soft bg-surface-soft/70 text-text-muted',
    };

    $statusLabel = match (true) {
        $total >= 10 => 'Limite atingido',
        $total >= 8 => 'Próximo do limite',
        default => 'Estável',
    };
@endphp

<x-card class="rounded-[2rem]" hover="false">
    <x-slot:header>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-2">
                <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">{{ $title }}</p>
                <h2 class="font-headline text-2xl font-black uppercase tracking-[0.14em] text-text">Fichas do jogador</h2>
                <p class="text-sm text-text-muted">Cinco cores disponíveis para comprar cartas e executar trocas.</p>
            </div>

            <div class="flex items-center gap-3">
                <span class="rounded-full border px-4 py-2 text-[11px] font-bold uppercase tracking-[0.18em] {{ $badgeClasses }}">
                    {{ $total }}/10 fichas
                </span>
                <span class="rounded-full border border-border-soft px-4 py-2 text-[11px] font-bold uppercase tracking-[0.18em] text-text-muted">
                    {{ $statusLabel }}
                </span>
            </div>
        </div>
    </x-slot:header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5" data-testid="player-token-inventory">
        @foreach ($inventories as $inventory)
            <div
                class="rounded-[1.6rem] border px-5 py-5 transition duration-200 {{ $inventory->quantity > 0
                    ? 'border-primary/20 bg-surface-soft/80 shadow-[0_0_24px_rgb(151_169_255_/_0.08)]'
                    : 'border-border-soft bg-background/35 opacity-75' }}"
                data-token-color="{{ $inventory->tokenColor->slug }}"
                data-token-quantity="{{ $inventory->quantity }}"
            >
                <div class="flex items-center justify-between gap-3">
                    <div class="space-y-2">
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">
                            {{ $colorLabels[$inventory->tokenColor->slug] ?? $inventory->tokenColor->name }}
                        </p>
                        <p class="font-headline text-3xl font-black uppercase tracking-[0.12em] text-text">
                            {{ str_pad((string) $inventory->quantity, 2, '0', STR_PAD_LEFT) }}
                        </p>
                    </div>

                    <x-token-dot :color="$inventory->tokenColor->slug" size="lg" />
                </div>
            </div>
        @endforeach
    </div>

    @if ($total >= 8)
        <div class="mt-5 rounded-[1.4rem] border border-warning/25 bg-warning/10 px-4 py-4 text-sm text-warning">
            {{ $total > 10 ? 'Você precisa devolver fichas para voltar ao limite de 10.' : 'Você está próximo do limite máximo de 10 fichas.' }}
        </div>
    @endif
</x-card>
