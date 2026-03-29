@props([
    'current' => null,
])

@php
    $player = auth()->user();
    $playerName = data_get($player, 'username') ?? data_get($player, 'name') ?? 'Piloto';
    $playerRank = data_get($player, 'playerRank.name') ?? 'Recruta Neon';

    $links = [
        ['label' => 'Arena', 'icon' => 'sports_esports', 'href' => route('arena'), 'key' => 'arena'],
        ['label' => 'Leaderboard', 'icon' => 'leaderboard', 'href' => route('leaderboard'), 'key' => 'leaderboard'],
        ['label' => 'Configurações', 'icon' => 'tune', 'href' => route('settings'), 'key' => 'settings'],
    ];
@endphp

<aside class="flex h-full w-full max-w-[19rem] flex-col border-r border-border-soft bg-background/80 px-5 py-5 backdrop-blur-xl lg:px-6">
    <div class="panel-muted rounded-3xl px-4 py-4">
        <div class="flex items-center gap-3">
            <div class="flex size-12 items-center justify-center rounded-2xl border border-primary/20 bg-primary/12 text-primary shadow-[0_0_26px_rgb(151_169_255_/_0.14)]">
                <span class="material-symbols-outlined text-[1.75rem]">account_circle</span>
            </div>

            <div class="min-w-0">
                <p class="truncate font-headline text-sm font-bold uppercase tracking-[0.16em] text-text">{{ $playerName }}</p>
                <p class="truncate text-xs text-primary">{{ $playerRank }}</p>
            </div>
        </div>
    </div>

    <nav class="mt-8 space-y-2">
        @foreach ($links as $link)
            @php($active = $current === $link['key'])

            <a
                href="{{ $link['href'] }}"
                @if ($link['href'] !== '#') wire:navigate @endif
                class="{{ $active ? 'border-primary/25 bg-primary/12 text-primary shadow-[0_0_24px_rgb(151_169_255_/_0.1)]' : 'border-transparent text-text-muted hover:border-border-soft hover:bg-white/4 hover:text-text' }} flex items-center gap-3 rounded-2xl border px-4 py-3 text-sm font-semibold transition"
            >
                <span class="material-symbols-outlined text-xl">{{ $link['icon'] }}</span>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="mt-auto space-y-3 pt-8">
        <x-button class="w-full" icon="casino" size="lg">
            Lançar Dado
        </x-button>

        <a href="#" class="flex items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-sm font-medium text-text-muted transition hover:border-border-soft hover:bg-white/4 hover:text-text">
            <span class="material-symbols-outlined text-xl">support_agent</span>
            <span>Suporte</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="flex w-full items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-left text-sm font-medium text-danger transition hover:border-danger/15 hover:bg-danger/8">
                <span class="material-symbols-outlined text-xl">logout</span>
                <span>Sair</span>
            </button>
        </form>
    </div>
</aside>
