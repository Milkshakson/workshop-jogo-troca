@props([
    'title' => null,
    'subtitle' => null,
])

@php
    $player = auth()->user();
    $playerName = data_get($player, 'username') ?? data_get($player, 'name') ?? 'Piloto';
    $playerRank = data_get($player, 'playerRank.name') ?? 'Recruta Neon';
@endphp

<header class="sticky top-0 z-30 border-b border-border-soft bg-background/75 backdrop-blur-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 lg:px-8">
        <div class="min-w-0">
            @if ($title)
                <h1 class="font-headline text-lg font-bold uppercase tracking-[0.18em] text-text">{{ $title }}</h1>
            @endif

            @if ($subtitle)
                <p class="mt-1 text-sm text-text-muted">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="flex items-center gap-3">
            <button type="button" class="inline-flex size-11 items-center justify-center rounded-2xl border border-border-soft bg-surface-soft text-text-muted transition hover:border-primary/20 hover:text-primary">
                <span class="material-symbols-outlined">notifications</span>
            </button>

            <div class="panel-muted flex items-center gap-3 rounded-2xl px-3 py-2">
                <div class="text-right">
                    <p class="font-headline text-xs font-bold uppercase tracking-[0.16em] text-text">{{ $playerName }}</p>
                    <p class="text-[11px] text-primary">{{ $playerRank }}</p>
                </div>

                <span class="material-symbols-outlined text-[2rem] text-primary">account_circle</span>
            </div>
        </div>
    </div>
</header>
